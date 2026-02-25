<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdCatProduct
 *
 * @ORM\Table(name="hd_cat_product", indexes={@ORM\Index(name="idFkCat", columns={"idFkCat"}), @ORM\Index(name="idFkProduct", columns={"idFkProduct"})})
 * @ORM\Entity
 */
class HdCatProduct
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
     * @var \Admin\Entity\HdCatalogue
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdCatalogue")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkCat", referencedColumnName="id")
     * })
     */
    private $idfkcat;

    /**
     * @var \Admin\Entity\RfqProduct
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqProduct")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkProduct", referencedColumnName="idProduct")
     * })
     */
    private $idfkproduct;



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
     * Set idfkcat
     *
     * @param \Admin\Entity\HdCatalogue $idfkcat
     *
     * @return HdCatProduct
     */
    public function setIdfkcat(\Admin\Entity\HdCatalogue $idfkcat = null)
    {
        $this->idfkcat = $idfkcat;

        return $this;
    }

    /**
     * Get idfkcat
     *
     * @return \Admin\Entity\HdCatalogue
     */
    public function getIdfkcat()
    {
        return $this->idfkcat;
    }

    /**
     * Set idfkproduct
     *
     * @param \Admin\Entity\RfqProduct $idfkproduct
     *
     * @return HdCatProduct
     */
    public function setIdfkproduct(\Admin\Entity\RfqProduct $idfkproduct = null)
    {
        $this->idfkproduct = $idfkproduct;

        return $this;
    }

    /**
     * Get idfkproduct
     *
     * @return \Admin\Entity\RfqProduct
     */
    public function getIdfkproduct()
    {
        return $this->idfkproduct;
    }
}
