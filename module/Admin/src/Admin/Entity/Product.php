<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Product
 *
 * @ORM\Table(name="product")
 * @ORM\Entity
 */
class Product
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idProduct", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idproduct;

    /**
     * @var string
     *
     * @ORM\Column(name="nameProduct", type="string", length=255, nullable=true)
     */
    private $nameproduct;

    /**
     * @var string
     *
     * @ORM\Column(name="certification", type="text", length=65535, nullable=true)
     */
    private $certification;

    /**
     * @var string
     *
     * @ORM\Column(name="format", type="text", length=65535, nullable=true)
     */
    private $format;

    /**
     * @var string
     *
     * @ORM\Column(name="content", type="text", length=65535, nullable=true)
     */
    private $content;



    /**
     * Get idproduct
     *
     * @return integer
     */
    public function getIdproduct()
    {
        return $this->idproduct;
    }

    /**
     * Set nameproduct
     *
     * @param string $nameproduct
     *
     * @return Product
     */
    public function setNameproduct($nameproduct)
    {
        $this->nameproduct = $nameproduct;

        return $this;
    }

    /**
     * Get nameproduct
     *
     * @return string
     */
    public function getNameproduct()
    {
        return $this->nameproduct;
    }

    /**
     * Set certification
     *
     * @param string $certification
     *
     * @return Product
     */
    public function setCertification($certification)
    {
        $this->certification = $certification;

        return $this;
    }

    /**
     * Get certification
     *
     * @return string
     */
    public function getCertification()
    {
        return $this->certification;
    }

    /**
     * Set format
     *
     * @param string $format
     *
     * @return Product
     */
    public function setFormat($format)
    {
        $this->format = $format;

        return $this;
    }

    /**
     * Get format
     *
     * @return string
     */
    public function getFormat()
    {
        return $this->format;
    }

    /**
     * Set content
     *
     * @param string $content
     *
     * @return Product
     */
    public function setContent($content)
    {
        $this->content = $content;

        return $this;
    }

    /**
     * Get content
     *
     * @return string
     */
    public function getContent()
    {
        return $this->content;
    }
}
