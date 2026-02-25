<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Productline
 *
 * @ORM\Table(name="productline")
 * @ORM\Entity
 */
class Productline
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idProductline", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idproductline;

    /**
     * @var integer
     *
     * @ORM\Column(name="productlineSeq", type="integer", nullable=false)
     */
    private $productlineseq;

    /**
     * @var string
     *
     * @ORM\Column(name="productFamilyCode", type="string", length=255, nullable=false)
     */
    private $productfamilycode;

    /**
     * @var string
     *
     * @ORM\Column(name="productLineCode", type="string", length=255, nullable=false)
     */
    private $productlinecode;

    /**
     * @var string
     *
     * @ORM\Column(name="productLineDesc", type="string", length=255, nullable=false)
     */
    private $productlinedesc;

    /**
     * @var string
     *
     * @ORM\Column(name="productLineType", type="string", length=255, nullable=false)
     */
    private $productlinetype;

    /**
     * @var integer
     *
     * @ORM\Column(name="techGroupSeq", type="integer", nullable=false)
     */
    private $techgroupseq;

    /**
     * @var string
     *
     * @ORM\Column(name="techGroupName", type="string", length=255, nullable=false)
     */
    private $techgroupname;



    /**
     * Get idproductline
     *
     * @return integer
     */
    public function getIdproductline()
    {
        return $this->idproductline;
    }

    /**
     * Set productlineseq
     *
     * @param integer $productlineseq
     *
     * @return Productline
     */
    public function setProductlineseq($productlineseq)
    {
        $this->productlineseq = $productlineseq;

        return $this;
    }

    /**
     * Get productlineseq
     *
     * @return integer
     */
    public function getProductlineseq()
    {
        return $this->productlineseq;
    }

    /**
     * Set productfamilycode
     *
     * @param string $productfamilycode
     *
     * @return Productline
     */
    public function setProductfamilycode($productfamilycode)
    {
        $this->productfamilycode = $productfamilycode;

        return $this;
    }

    /**
     * Get productfamilycode
     *
     * @return string
     */
    public function getProductfamilycode()
    {
        return $this->productfamilycode;
    }

    /**
     * Set productlinecode
     *
     * @param string $productlinecode
     *
     * @return Productline
     */
    public function setProductlinecode($productlinecode)
    {
        $this->productlinecode = $productlinecode;

        return $this;
    }

    /**
     * Get productlinecode
     *
     * @return string
     */
    public function getProductlinecode()
    {
        return $this->productlinecode;
    }

    /**
     * Set productlinedesc
     *
     * @param string $productlinedesc
     *
     * @return Productline
     */
    public function setProductlinedesc($productlinedesc)
    {
        $this->productlinedesc = $productlinedesc;

        return $this;
    }

    /**
     * Get productlinedesc
     *
     * @return string
     */
    public function getProductlinedesc()
    {
        return $this->productlinedesc;
    }

    /**
     * Set productlinetype
     *
     * @param string $productlinetype
     *
     * @return Productline
     */
    public function setProductlinetype($productlinetype)
    {
        $this->productlinetype = $productlinetype;

        return $this;
    }

    /**
     * Get productlinetype
     *
     * @return string
     */
    public function getProductlinetype()
    {
        return $this->productlinetype;
    }

    /**
     * Set techgroupseq
     *
     * @param integer $techgroupseq
     *
     * @return Productline
     */
    public function setTechgroupseq($techgroupseq)
    {
        $this->techgroupseq = $techgroupseq;

        return $this;
    }

    /**
     * Get techgroupseq
     *
     * @return integer
     */
    public function getTechgroupseq()
    {
        return $this->techgroupseq;
    }

    /**
     * Set techgroupname
     *
     * @param string $techgroupname
     *
     * @return Productline
     */
    public function setTechgroupname($techgroupname)
    {
        $this->techgroupname = $techgroupname;

        return $this;
    }

    /**
     * Get techgroupname
     *
     * @return string
     */
    public function getTechgroupname()
    {
        return $this->techgroupname;
    }
}
