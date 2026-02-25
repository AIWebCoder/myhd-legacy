<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Productfamily
 *
 * @ORM\Table(name="productfamily")
 * @ORM\Entity
 */
class Productfamily
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idProductFamily", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idproductfamily;

    /**
     * @var string
     *
     * @ORM\Column(name="codeProductFamily", type="string", length=45, nullable=false)
     */
    private $codeproductfamily;

    /**
     * @var string
     *
     * @ORM\Column(name="libelleProductFamily", type="string", length=255, nullable=false)
     */
    private $libelleproductfamily;



    /**
     * Get idproductfamily
     *
     * @return integer
     */
    public function getIdproductfamily()
    {
        return $this->idproductfamily;
    }

    /**
     * Set codeproductfamily
     *
     * @param string $codeproductfamily
     *
     * @return Productfamily
     */
    public function setCodeproductfamily($codeproductfamily)
    {
        $this->codeproductfamily = $codeproductfamily;

        return $this;
    }

    /**
     * Get codeproductfamily
     *
     * @return string
     */
    public function getCodeproductfamily()
    {
        return $this->codeproductfamily;
    }

    /**
     * Set libelleproductfamily
     *
     * @param string $libelleproductfamily
     *
     * @return Productfamily
     */
    public function setLibelleproductfamily($libelleproductfamily)
    {
        $this->libelleproductfamily = $libelleproductfamily;

        return $this;
    }

    /**
     * Get libelleproductfamily
     *
     * @return string
     */
    public function getLibelleproductfamily()
    {
        return $this->libelleproductfamily;
    }
}
