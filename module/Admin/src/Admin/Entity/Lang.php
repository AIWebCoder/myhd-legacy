<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Lang
 *
 * @ORM\Table(name="lang")
 * @ORM\Entity
 */
class Lang
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idLang", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idlang;

    /**
     * @var string
     *
     * @ORM\Column(name="nameLang", type="text", length=65535, nullable=false)
     */
    private $namelang;

    /**
     * @var string
     *
     * @ORM\Column(name="isoCodeLang", type="text", length=65535, nullable=false)
     */
    private $isocodelang;

    /**
     * @var boolean
     *
     * @ORM\Column(name="statusLang", type="boolean", nullable=false)
     */
    private $statuslang;

    /**
     * @var \Doctrine\Common\Collections\Collection
     *
     * @ORM\ManyToMany(targetEntity="Admin\Entity\Configuration", inversedBy="langidlang")
     * @ORM\JoinTable(name="configuration_has_lang",
     *   joinColumns={
     *     @ORM\JoinColumn(name="langIdlang", referencedColumnName="idLang")
     *   },
     *   inverseJoinColumns={
     *     @ORM\JoinColumn(name="configurationIdconfiguration", referencedColumnName="idConfiguration")
     *   }
     * )
     */
    private $configurationidconfiguration;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->configurationidconfiguration = new \Doctrine\Common\Collections\ArrayCollection();
    }


    /**
     * Get idlang
     *
     * @return integer
     */
    public function getIdlang()
    {
        return $this->idlang;
    }

    /**
     * Set namelang
     *
     * @param string $namelang
     *
     * @return Lang
     */
    public function setNamelang($namelang)
    {
        $this->namelang = $namelang;

        return $this;
    }

    /**
     * Get namelang
     *
     * @return string
     */
    public function getNamelang()
    {
        return $this->namelang;
    }

    /**
     * Set isocodelang
     *
     * @param string $isocodelang
     *
     * @return Lang
     */
    public function setIsocodelang($isocodelang)
    {
        $this->isocodelang = $isocodelang;

        return $this;
    }

    /**
     * Get isocodelang
     *
     * @return string
     */
    public function getIsocodelang()
    {
        return $this->isocodelang;
    }

    /**
     * Set statuslang
     *
     * @param boolean $statuslang
     *
     * @return Lang
     */
    public function setStatuslang($statuslang)
    {
        $this->statuslang = $statuslang;

        return $this;
    }

    /**
     * Get statuslang
     *
     * @return boolean
     */
    public function getStatuslang()
    {
        return $this->statuslang;
    }

    /**
     * Add configurationidconfiguration
     *
     * @param \Admin\Entity\Configuration $configurationidconfiguration
     *
     * @return Lang
     */
    public function addConfigurationidconfiguration(\Admin\Entity\Configuration $configurationidconfiguration)
    {
        $this->configurationidconfiguration[] = $configurationidconfiguration;

        return $this;
    }

    /**
     * Remove configurationidconfiguration
     *
     * @param \Admin\Entity\Configuration $configurationidconfiguration
     */
    public function removeConfigurationidconfiguration(\Admin\Entity\Configuration $configurationidconfiguration)
    {
        $this->configurationidconfiguration->removeElement($configurationidconfiguration);
    }

    /**
     * Get configurationidconfiguration
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getConfigurationidconfiguration()
    {
        return $this->configurationidconfiguration;
    }
}
