<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdProductSupplier
 *
 * @ORM\Table(name="hd_product_supplier", indexes={@ORM\Index(name="idFkFamilyProduct", columns={"idFkFamilyProduct"})})
 * @ORM\Entity
 */
class HdProductSupplier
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
     * @var integer
     *
     * @ORM\Column(name="qteMin", type="integer", nullable=true)
     */
    private $qtemin;

    /**
     * @var integer
     *
     * @ORM\Column(name="qteMax", type="integer", nullable=true)
     */
    private $qtemax;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkSupplier", type="bigint", nullable=false)
     */
    private $idfksupplier;

    /**
     * @var \Admin\Entity\RfqFamily
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqFamily")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkFamilyProduct", referencedColumnName="idFamily")
     * })
     */
    private $idfkfamilyproduct;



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
     * Set qtemin
     *
     * @param integer $qtemin
     *
     * @return HdProductSupplier
     */
    public function setQtemin($qtemin)
    {
        $this->qtemin = $qtemin;

        return $this;
    }

    /**
     * Get qtemin
     *
     * @return integer
     */
    public function getQtemin()
    {
        return $this->qtemin;
    }

    /**
     * Set qtemax
     *
     * @param integer $qtemax
     *
     * @return HdProductSupplier
     */
    public function setQtemax($qtemax)
    {
        $this->qtemax = $qtemax;

        return $this;
    }

    /**
     * Get qtemax
     *
     * @return integer
     */
    public function getQtemax()
    {
        return $this->qtemax;
    }

    /**
     * Set idfksupplier
     *
     * @param integer $idfksupplier
     *
     * @return HdProductSupplier
     */
    public function setIdfksupplier($idfksupplier)
    {
        $this->idfksupplier = $idfksupplier;

        return $this;
    }

    /**
     * Get idfksupplier
     *
     * @return integer
     */
    public function getIdfksupplier()
    {
        return $this->idfksupplier;
    }

    /**
     * Set idfkfamilyproduct
     *
     * @param \Admin\Entity\RfqFamily $idfkfamilyproduct
     *
     * @return HdProductSupplier
     */
    public function setIdfkfamilyproduct(\Admin\Entity\RfqFamily $idfkfamilyproduct = null)
    {
        $this->idfkfamilyproduct = $idfkfamilyproduct;

        return $this;
    }

    /**
     * Get idfkfamilyproduct
     *
     * @return \Admin\Entity\RfqFamily
     */
    public function getIdfkfamilyproduct()
    {
        return $this->idfkfamilyproduct;
    }
}
