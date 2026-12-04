<?php

namespace App\Controller\Admin;

use App\Entity\Task;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class TaskCrudController extends AbstractCrudController
{
        public static function getEntityFqcn(): string
        {
        return Task::class;
        }
        public function configureCrud(Crud $crud): Crud
        {
        return $crud->setDefaultSort(['id' => 'DESC'])->setPaginatorPageSize(25);

    }



public function configureActions(Actions $actions): Actions
        {
                return $actions->add(Crud::PAGE_INDEX, Action::DETAIL)->disable(Action::NEW, Action::EDIT,
                Action::DELETE, Action::BATCH_DELETE);
        }


public function configureFields(string $pageName): iterable
        {
        yield IdField::new('id');
        yield TextField::new('title');
        yield TextField::new('owner.email', 'Owner');
        yield TextField::new('statusLabel', 'Status');
        yield DateTimeField::new('createdAt');
        }
}