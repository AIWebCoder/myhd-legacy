<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdPriceList
 *
 * @ORM\Table(name="hd_price_list")
 * @ORM\Entity
 */
class HdPriceList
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
     * @ORM\Column(name="qteMin", type="integer", nullable=false)
     */
    private $qtemin;

    /**
     * @var integer
     *
     * @ORM\Column(name="qteMax", type="integer", nullable=false)
     */
    private $qtemax;

    /**
     * @var string
     *
     * @ORM\Column(name="price", type="decimal", precision=10, scale=2, nullable=false)
     */
    private $price;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkFamily", type="bigint", nullable=false)
     */
    private $idfkfamily;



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
     * @return HdPriceList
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
     * @return HdPriceList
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
     * Set price
     *
     * @param string $price
     *
     * @return HdPriceList
     */
    public function setPrice($price)
    {
        $this->price = $price;

        return $this;
    }

    /**
     * Get price
     *
     * @return string
     */
    public function getPrice()
    {
        return $this->price;
    }

    /**
     * Set idfkfamily
     *
     * @param integer $idfkfamily
     *
     * @return HdPriceList
     */
    public function setIdfkfamily($idfkfamily)
    {
        $this->idfkfamily = $idfkfamily;

        return $this;
    }

    /**
     * Get idfkfamily
     *
     * @return integer
     */
    public function getIdfkfamily()
    {
        return $this->idfkfamily;
    }
}
