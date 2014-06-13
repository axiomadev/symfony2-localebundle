<?php

namespace Axioma\LocaleBundle\Admin;

use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Symfony\Component\Locale\Locale;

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
        $locales = Locale::getLocales();

        // Remove disable languages
        foreach ($locales as $key => $code) {
            if (mb_strlen($code) !== 2) {
                unset ($locales[$key]);
            }
        }

        // Set names
        $locales = array_flip($locales);
        foreach ($locales as $locale => $null) {
            $locales[$locale] = Locale::getDisplayLanguage($locale);
        }

        $formMapper
            ->add(
                'translations',
                'a2lix_translations_gedmo',
                array(
                    'required' => true,
                    'translatable_class' => 'Axioma\LocaleBundle\Entity\Locale',
                    'fields' => array(
                        'title' => array(
                            'label' => 'admin.locale.title',
                            'field_type' => 'text',
                        )
                    )
                )
            )
            ->add(
                'code',
                'choice',
                array(
                    'label' => 'admin.locale.code',
                    'choices' => $locales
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
                'doctrine_orm_callback',
                array(
                    'callback' => array($this, 'getTitleFilter'),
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

    public function getTitleFilter($queryBuilder, $alias, $field, $value)
    {
        if (!$value['value']) {
            return;
        }

        /**
         * @var $queryBuilder QueryBuilder
         */
        $queryBuilder
            ->leftJoin(sprintf('%s.translations', $alias),'t')
            ->where('t.field = :titleField')
            ->andWhere('t.content LIKE :value')
            ->setParameters(array('titleField' => 'title', 'value' => '%'.$value['value'].'%'))
        ;
    }

}
