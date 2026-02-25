<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PfProduct
 *
 * @ORM\Table(name="pf_product")
 * @ORM\Entity
 */
class PfProduct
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
     * @ORM\Column(name="customer", type="string", length=255, nullable=true)
     */
    private $customer;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateimporter", type="datetime", nullable=true)
     */
    private $dateimporter;

    /**
     * @var string
     *
     * @ORM\Column(name="identifiant_produit", type="string", length=255, nullable=true)
     */
    private $identifiantProduit;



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
     * Set customer
     *
     * @param string $customer
     *
     * @return PfProduct
     */
    public function setCustomer($customer)
    {
        $this->customer = $customer;

        return $this;
    }

    /**
     * Get customer
     *
     * @return string
     */
    public function getCustomer()
    {
        return $this->customer;
    }

    /**
     * Set dateimporter
     *
     * @param \DateTime $dateimporter
     *
     * @return PfProduct
     */
    public function setDateimporter($dateimporter)
    {
        $this->dateimporter = $dateimporter;

        return $this;
    }

    /**
     * Get dateimporter
     *
     * @return \DateTime
     */
    public function getDateimporter()
    {
        return $this->dateimporter;
    }

    /**
     * Set identifiantProduit
     *
     * @param string $identifiantProduit
     *
     * @return PfProduct
     */
    public function setIdentifiantProduit($identifiantProduit)
    {
        $this->identifiantProduit = $identifiantProduit;

        return $this;
    }

    /**
     * Get identifiantProduit
     *
     * @return string
     */
    public function getIdentifiantProduit()
    {
        return $this->identifiantProduit;
    }
}
