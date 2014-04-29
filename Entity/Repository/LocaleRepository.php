<?php

namespace Axioma\LocaleBundle\Entity\Repository;

use Doctrine\ORM\EntityRepository;
use Axioma\LocaleBundle\Entity\Locale;

/**
 * Class LocaleRepository
 */
class LocaleRepository extends EntityRepository
{
    /**
     * Gets codes as array.
     *
     * @param bool $isActive
     *
     * @return array
     */
    public function getCodesAsArray($isActive = true)
    {
        $qb = $this->createQueryBuilder('l');

        if ($isActive) {
            $qb->where('l.isActive = 1');
        }

        $locales = $qb->getQuery()->getResult();
        $codes = array();

        foreach ($locales as $locale) {
            /** @var Locale $locale */
            $codes[] = $locale->getCode();
        }

        return $codes;
    }
}