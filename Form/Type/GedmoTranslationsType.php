<?php
namespace Axioma\LocaleBundle\Form\Type;

use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\FormEvent;
use Doctrine\Common\Persistence\ObjectManager;
use A2lix\TranslationFormBundle\Form\EventListener\GedmoTranslationsListener;
use A2lix\TranslationFormBundle\TranslationForm\GedmoTranslationForm;
use A2lix\TranslationFormBundle\Form\Type\GedmoTranslationsType as BaseGedmoTranslationsType;

class GedmoTranslationsType extends BaseGedmoTranslationsType
{
    /**
     * Constructor
     *
     * @param GedmoTranslationsListener $translationsListener
     * @param GedmoTranslationForm      $translationForm
     * @param ObjectManager             $om
     * @param bool                      $required
     */
    public function __construct(GedmoTranslationsListener $translationsListener, GedmoTranslationForm $translationForm,
                                ObjectManager $om, $required)
    {
        $locales = $om->getRepository('LocaleBundle:Locale')->getCodesAsArray();

        parent::__construct($translationsListener, $translationForm, $locales, $required);
    }

    public function getParent()
    {
        return 'a2lix_translations_gedmo';
    }

    /**
     * {@inheritDoc}
     */
    public function getName()
    {
        return 'a2lix_translations_gedmo';
    }
}