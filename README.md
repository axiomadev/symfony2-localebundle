Axioma Locale Bundle
=====================
---------
Configuration
---------

- Add line to the block "require":
    "axioma/locale-bundle": "dev-master"

- Run composer

- Enable bundle in AppKernel.php:
    "new Axioma\LocaleBundle\LocaleBundle(),"

---------
Using
---------

You can add new locales in admin block 'Locales'. After it field type 'a2lix_translations_gedmo' will load available locales from database and pass them to your edit form

For example:

$formMapper
    ->add(
        'translations',
        'a2lix_translations_gedmo',
        array(
            'required' => true,
            'translatable_class' => 'Your\Namespace\Entity\Something',
            'fields' => array(
                'title' => array(
                    'field_type' => 'text',
                )
            )
        )
    )