Axioma Locale Bundle
=====================

---------
Configuration
---------

- Add line to the block "require":

```yaml
"axioma/locale-bundle": "dev-master"
```

- Run composer

```bash
composer update axioma/locale-bundle
```

- Enable bundle in AppKernel.php:

```php
"new Axioma\LocaleBundle\LocaleBundle(),"
```

---------
Using
---------

You can add new locales in admin block 'Locales'.
After that field type 'a2lix_translations_gedmo' will load available locales
from database and pass them to your edit form

For example:

```php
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
```