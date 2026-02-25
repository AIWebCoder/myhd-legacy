<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PfFieldsValue
 *
 * @ORM\Table(name="pf_fields_value")
 * @ORM\Entity
 */
class PfFieldsValue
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
     * @var integer
     *
     * @ORM\Column(name="id_produit", type="integer", nullable=false)
     */
    private $idProduit;

    /**
     * @var integer
     *
     * @ORM\Column(name="id_fields", type="integer", nullable=false)
     */
    private $idFields;

    /**
     * @var string
     *
     * @ORM\Column(name="value", type="text", length=65535, nullable=true)
     */
    private $value;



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
     * Set idProduit
     *
     * @param integer $idProduit
     *
     * @return PfFieldsValue
     */
    public function setIdProduit($idProduit)
    {
        $this->idProduit = $idProduit;

        return $this;
    }

    /**
     * Get idProduit
     *
     * @return integer
     */
    public function getIdProduit()
    {
        return $this->idProduit;
    }

    /**
     * Set idFields
     *
     * @param integer $idFields
     *
     * @return PfFieldsValue
     */
    public function setIdFields($idFields)
    {
        $this->idFields = $idFields;

        return $this;
    }

    /**
     * Get idFields
     *
     * @return integer
     */
    public function getIdFields()
    {
        return $this->idFields;
    }

    /**
     * Set value
     *
     * @param string $value
     *
     * @return PfFieldsValue
     */
    public function setValue($value)
    {
        $this->value = $value;

        return $this;
    }

    /**
     * Get value
     *
     * @return string
     */
    public function getValue()
    {
        return $this->value;
    }
}
