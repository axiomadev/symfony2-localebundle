<?php

namespace Axioma\LocaleBundle\Admin;

use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;

class LocaleAdmin extends Admin
{

    protected $baseRouteName = 'locale';
    protected $baseRoutePattern = 'locale';

    public function getExportFormats()
    {
        return array();
    }

    public function getIcon()
    {
        return 'bundles/locale/icons/language.png';
    }

    /**
     * @param \Sonata\AdminBundle\Form\FormMapper $formMapper
     *
     * @return void
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper
            ->add(
                'title',
                null,
                array(
                    'label' => 'admin.locale.title'
                )
            )
            ->add(
                'code',
                'locale',
                array(
                    'label' => 'admin.locale.code'
                )
            )
            ->add(
                'isActive',
                null,
                array(
                    'label' => 'admin.locale.isActive',
                    'required' => false,
                )
            )
        ;
    }

    /**
     * @param \Sonata\AdminBundle\Datagrid\ListMapper $listMapper
     *
     * @return void
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add(
                'title',
                null,
                array(
                    'label' => 'admin.locale.title'
                )
            )
            ->add(
                'code',
                null,
                array(
                    'label' => 'admin.locale.code'
                )
            )
            ->add(
                'isActive',
                null,
                array(
                    'label' => 'admin.locale.isActive',
                    'editable' => true
                )
            )
            ->add('_action', 'actions', array(
                'actions' => array(
                    'edit' => array(),
                    'delete' => array(),
                )
            ));
        ;
    }

    /**
     * @param \Sonata\AdminBundle\Datagrid\DatagridMapper $datagridMapper
     *
     * @return void
     */
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper
            ->add(
                'title',
                null,
                array(
                    'label' => 'admin.locale.title'
                )
            )
            ->add(
                'code',
                null,
                array(
                    'label' => 'admin.locale.code'
                )
            )
        ;
    }
}
