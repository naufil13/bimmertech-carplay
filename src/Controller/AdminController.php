<?php

namespace App\Controller;

use App\Entity\SoftwareVersion;
use App\Form\SoftwareVersionType;
use App\Repository\SoftwareVersionRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin', name: 'admin_')]
class AdminController extends AbstractController
{
    public function __construct(
        private readonly SoftwareVersionRepositoryInterface $repository,
    ) {}

    #[Route('', name: 'index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('admin/index.html.twig', [
            'versions' => $this->repository->findAllSorted('name'),
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $version = new SoftwareVersion();
        $form    = $this->createForm(SoftwareVersionType::class, $version);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->repository->save($version);
            $this->addFlash('success', 'Version added successfully.');
            return $this->redirectToRoute('admin_index');
        }

        return $this->render('admin/form.html.twig', [
            'form'  => $form,
            'title' => 'Add Software Version',
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, int $id): Response
    {
        $version = $this->repository->findById($id);

        if ($version === null) {
            throw $this->createNotFoundException('Software version not found.');
        }

        $form = $this->createForm(SoftwareVersionType::class, $version);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->repository->save($version);
            $this->addFlash('success', 'Version updated successfully.');
            return $this->redirectToRoute('admin_index');
        }

        return $this->render('admin/form.html.twig', [
            'form'    => $form,
            'title'   => 'Edit Software Version',
            'version' => $version,
        ]);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, int $id): Response
    {
        $version = $this->repository->findById($id);

        if ($version === null) {
            throw $this->createNotFoundException('Software version not found.');
        }

        if ($this->isCsrfTokenValid('delete-' . $id, $request->request->get('_token'))) {
            $this->repository->delete($version);
            $this->addFlash('success', 'Version deleted.');
        }

        return $this->redirectToRoute('admin_index');
    }
}