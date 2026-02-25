<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PIndicateur
 *
 * @ORM\Table(name="p_indicateur", indexes={@ORM\Index(name="fk_p_indicateur_p_indicateur1_idx", columns={"id_parent"})})
 * @ORM\Entity
 */
class PIndicateur
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=245, nullable=true)
     */
    private $type;

    /**
     * @var string
     *
     * @ORM\Column(name="libelle", type="string", length=245, nullable=true)
     */
    private $libelle;

    /**
     * @var string
     *
     * @ORM\Column(name="code", type="string", length=245, nullable=true)
     */
    private $code;

    /**
     * @var string
     *
     * @ORM\Column(name="input_type", type="string", length=245, nullable=true)
     */
    private $inputType;

    /**
     * @var boolean
     *
     * @ORM\Column(name="validation", type="boolean", nullable=true)
     */
    private $validation;

    /**
     * @var integer
     *
     * @ORM\Column(name="ordre", type="integer", nullable=true)
     */
    private $ordre;

    /**
     * @var \Admin\Entity\PIndicateur
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PIndicateur")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_parent", referencedColumnName="id")
     * })
     */
    private $idParent;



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
     * Set type
     *
     * @param string $type
     *
     * @return PIndicateur
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type
     *
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set libelle
     *
     * @param string $libelle
     *
     * @return PIndicateur
     */
    public function setLibelle($libelle)
    {
        $this->libelle = $libelle;

        return $this;
    }

    /**
     * Get libelle
     *
     * @return string
     */
    public function getLibelle()
    {
        return $this->libelle;
    }

    /**
     * Set code
     *
     * @param string $code
     *
     * @return PIndicateur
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
     * Set inputType
     *
     * @param string $inputType
     *
     * @return PIndicateur
     */
    public function setInputType($inputType)
    {
        $this->inputType = $inputType;

        return $this;
    }

    /**
     * Get inputType
     *
     * @return string
     */
    public function getInputType()
    {
        return $this->inputType;
    }

    /**
     * Set validation
     *
     * @param boolean $validation
     *
     * @return PIndicateur
     */
    public function setValidation($validation)
    {
        $this->validation = $validation;

        return $this;
    }

    /**
     * Get validation
     *
     * @return boolean
     */
    public function getValidation()
    {
        return $this->validation;
    }

    /**
     * Set ordre
     *
     * @param integer $ordre
     *
     * @return PIndicateur
     */
    public function setOrdre($ordre)
    {
        $this->ordre = $ordre;

        return $this;
    }

    /**
     * Get ordre
     *
     * @return integer
     */
    public function getOrdre()
    {
        return $this->ordre;
    }

    /**
     * Set idParent
     *
     * @param \Admin\Entity\PIndicateur $idParent
     *
     * @return PIndicateur
     */
    public function setIdParent(\Admin\Entity\PIndicateur $idParent = null)
    {
        $this->idParent = $idParent;

        return $this;
    }

    /**
     * Get idParent
     *
     * @return \Admin\Entity\PIndicateur
     */
    public function getIdParent()
    {
        return $this->idParent;
    }
}
