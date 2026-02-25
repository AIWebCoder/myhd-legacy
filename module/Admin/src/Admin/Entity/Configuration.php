<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Configuration
 *
 * @ORM\Table(name="configuration")
 * @ORM\Entity
 */
class Configuration
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idConfiguration", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idconfiguration;

    /**
     * @var string
     *
     * @ORM\Column(name="keyConfiguration", type="string", length=250, nullable=false)
     */
    private $keyconfiguration;

    /**
     * @var string
     *
     * @ORM\Column(name="valueConfiguration", type="text", length=65535, nullable=false)
     */
    private $valueconfiguration;

    /**
     * @var string
     *
     * @ORM\Column(name="dateAddConfiguration", type="decimal", precision=11, scale=0, nullable=false)
     */
    private $dateaddconfiguration;

    /**
     * @var string
     *
     * @ORM\Column(name="dateUpdConfiguration", type="decimal", precision=11, scale=0, nullable=true)
     */
    private $dateupdconfiguration;

    /**
     * @var \Doctrine\Common\Collections\Collection
     *
     * @ORM\ManyToMany(targetEntity="Admin\Entity\Lang", mappedBy="configurationidconfiguration")
     */
    private $langidlang;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->langidlang = new \Doctrine\Common\Collections\ArrayCollection();
    }


    /**
     * Get idconfiguration
     *
     * @return integer
     */
    public function getIdconfiguration()
    {
        return $this->idconfiguration;
    }

    /**
     * Set keyconfiguration
     *
     * @param string $keyconfiguration
     *
     * @return Configuration
     */
    public function setKeyconfiguration($keyconfiguration)
    {
        $this->keyconfiguration = $keyconfiguration;

        return $this;
    }

    /**
     * Get keyconfiguration
     *
     * @return string
     */
    public function getKeyconfiguration()
    {
        return $this->keyconfiguration;
    }

    /**
     * Set valueconfiguration
     *
     * @param string $valueconfiguration
     *
     * @return Configuration
     */
    public function setValueconfiguration($valueconfiguration)
    {
        $this->valueconfiguration = $valueconfiguration;

        return $this;
    }

    /**
     * Get valueconfiguration
     *
     * @return string
     */
    public function getValueconfiguration()
    {
        return $this->valueconfiguration;
    }

    /**
     * Set dateaddconfiguration
     *
     * @param string $dateaddconfiguration
     *
     * @return Configuration
     */
    public function setDateaddconfiguration($dateaddconfiguration)
    {
        $this->dateaddconfiguration = $dateaddconfiguration;

        return $this;
    }

    /**
     * Get dateaddconfiguration
     *
     * @return string
     */
    public function getDateaddconfiguration()
    {
        return $this->dateaddconfiguration;
    }

    /**
     * Set dateupdconfiguration
     *
     * @param string $dateupdconfiguration
     *
     * @return Configuration
     */
    public function setDateupdconfiguration($dateupdconfiguration)
    {
        $this->dateupdconfiguration = $dateupdconfiguration;

        return $this;
    }

    /**
     * Get dateupdconfiguration
     *
     * @return string
     */
    public function getDateupdconfiguration()
    {
        return $this->dateupdconfiguration;
    }

    /**
     * Add langidlang
     *
     * @param \Admin\Entity\Lang $langidlang
     *
     * @return Configuration
     */
    public function addLangidlang(\Admin\Entity\Lang $langidlang)
    {
        $this->langidlang[] = $langidlang;

        return $this;
    }

    /**
     * Remove langidlang
     *
     * @param \Admin\Entity\Lang $langidlang
     */
    public function removeLangidlang(\Admin\Entity\Lang $langidlang)
    {
        $this->langidlang->removeElement($langidlang);
    }

    /**
     * Get langidlang
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getLangidlang()
    {
        return $this->langidlang;
    }
}
