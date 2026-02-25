<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * DealerConfiguration
 *
 * @ORM\Table(name="dealer_configuration")
 * @ORM\Entity
 */
class DealerConfiguration
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idDealerConfiguration", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $iddealerconfiguration;

    /**
     * @var string
     *
     * @ORM\Column(name="dealer_logo", type="string", length=255, nullable=true)
     */
    private $dealerLogo;

    /**
     * @var string
     *
     * @ORM\Column(name="dealer_accroche", type="text", length=65535, nullable=true)
     */
    private $dealerAccroche;

    /**
     * @var string
     *
     * @ORM\Column(name="dealer_legal_notice", type="text", length=65535, nullable=true)
     */
    private $dealerLegalNotice;



    /**
     * Get iddealerconfiguration
     *
     * @return integer
     */
    public function getIddealerconfiguration()
    {
        return $this->iddealerconfiguration;
    }

    /**
     * Set dealerLogo
     *
     * @param string $dealerLogo
     *
     * @return DealerConfiguration
     */
    public function setDealerLogo($dealerLogo)
    {
        $this->dealerLogo = $dealerLogo;

        return $this;
    }

    /**
     * Get dealerLogo
     *
     * @return string
     */
    public function getDealerLogo()
    {
        return $this->dealerLogo;
    }

    /**
     * Set dealerAccroche
     *
     * @param string $dealerAccroche
     *
     * @return DealerConfiguration
     */
    public function setDealerAccroche($dealerAccroche)
    {
        $this->dealerAccroche = $dealerAccroche;

        return $this;
    }

    /**
     * Get dealerAccroche
     *
     * @return string
     */
    public function getDealerAccroche()
    {
        return $this->dealerAccroche;
    }

    /**
     * Set dealerLegalNotice
     *
     * @param string $dealerLegalNotice
     *
     * @return DealerConfiguration
     */
    public function setDealerLegalNotice($dealerLegalNotice)
    {
        $this->dealerLegalNotice = $dealerLegalNotice;

        return $this;
    }

    /**
     * Get dealerLegalNotice
     *
     * @return string
     */
    public function getDealerLegalNotice()
    {
        return $this->dealerLegalNotice;
    }
}
