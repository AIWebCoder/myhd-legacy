<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdTechnicalGroups
 *
 * @ORM\Table(name="hd_technical_groups")
 * @ORM\Entity
 */
class HdTechnicalGroups
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="code", type="string", length=45, nullable=false)
     */
    private $code;

    /**
     * @var string
     *
     * @ORM\Column(name="codeValeur", type="string", length=255, nullable=true)
     */
    private $codevaleur;

    /**
     * @var string
     *
     * @ORM\Column(name="valeur", type="text", length=65535, nullable=false)
     */
    private $valeur;

    /**
     * @var string
     *
     * @ORM\Column(name="typeGroup", type="string", length=45, nullable=false)
     */
    private $typegroup;

    /**
     * @var boolean
     *
     * @ORM\Column(name="requireTxtField", type="boolean", nullable=false)
     */
    private $requiretxtfield = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="labelTxtField", type="text", length=65535, nullable=true)
     */
    private $labeltxtfield;



    /**
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set code
     *
     * @param string $code
     *
     * @return HdTechnicalGroups
     */
    public function setCode($code)
    {
        $this->code = $code;

        return $this;
    }

    /**
     * Get code
     *
     * @return string
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * Set codevaleur
     *
     * @param string $codevaleur
     *
     * @return HdTechnicalGroups
     */
    public function setCodevaleur($codevaleur)
    {
        $this->codevaleur = $codevaleur;

        return $this;
    }

    /**
     * Get codevaleur
     *
     * @return string
     */
    public function getCodevaleur()
    {
        return $this->codevaleur;
    }

    /**
     * Set valeur
     *
     * @param string $valeur
     *
     * @return HdTechnicalGroups
     */
    public function setValeur($valeur)
    {
        $this->valeur = $valeur;

        return $this;
    }

    /**
     * Get valeur
     *
     * @return string
     */
    public function getValeur()
    {
        return $this->valeur;
    }

    /**
     * Set typegroup
     *
     * @param string $typegroup
     *
     * @return HdTechnicalGroups
     */
    public function setTypegroup($typegroup)
    {
        $this->typegroup = $typegroup;

        return $this;
    }

    /**
     * Get typegroup
     *
     * @return string
     */
    public function getTypegroup()
    {
        return $this->typegroup;
    }

    /**
     * Set requiretxtfield
     *
     * @param boolean $requiretxtfield
     *
     * @return HdTechnicalGroups
     */
    public function setRequiretxtfield($requiretxtfield)
    {
        $this->requiretxtfield = $requiretxtfield;

        return $this;
    }

    /**
     * Get requiretxtfield
     *
     * @return boolean
     */
    public function getRequiretxtfield()
    {
        return $this->requiretxtfield;
    }

    /**
     * Set labeltxtfield
     *
     * @param string $labeltxtfield
     *
     * @return HdTechnicalGroups
     */
    public function setLabeltxtfield($labeltxtfield)
    {
        $this->labeltxtfield = $labeltxtfield;

        return $this;
    }

    /**
     * Get labeltxtfield
     *
     * @return string
     */
    public function getLabeltxtfield()
    {
        return $this->labeltxtfield;
    }
}
