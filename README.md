Axioma Locale Bundle
======================

Features
-------------

- Adds fully functional section to the SonataAdmin

Preview
-------------
![Page Bundle](http://i.imgur.com/hm2kqjr.png)

Installation
-------------

1. Add bundle into composer.json
2. And add axioma repository for all our bundles
3. Download FeedbackBundle via composer
4. Enable the Bundle
5. Install assets
6. Update your database schema
7. (Optionally) Change group for sonata dashboard
8. (Optionally) Change label for sonata dashboard
9. Usage

***

#### 1. Add line to the block "require":

```yaml
"axioma/locale-bundle": "dev-master"
```

#### 2. Add "repositories" block if not exists or add line to existing:

```yaml
{
    "repositories": [
        {
            "type": "composer",
            "url": "http://packages.axioma.lv"
        }
    ]
}
```

#### 3. Run composer

```bash
composer update axioma/locale-bundle
```

#### 4. Enable bundles in AppKernel.php

```php
new Axioma\LocaleBundle\LocaleBundle(),
```

#### 5. Install new assets

```bash
php app/console assets:publish web --symlink
```

#### 6.Update your database schema

```bash
php app/console doctrine:schema:update --force
```

#### 7. (Optionally) Add parameter to your services.yml

```yaml
axioma.locales.admin.group: 'Content'
```

#### 8. (Optionally) Add parameter to your services.yml

```yaml
axioma.locales.admin.label: 'Languages'
```

#### 9. Usage
You can add new locales in admin block 'Locales'. After that field type 'a2lix_translations_gedmo' will load available locales from database and pass them to your edit form.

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
