<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqFamily
 *
 * @ORM\Table(name="rfq_family", indexes={@ORM\Index(name="fk_product_family_product_family1_idx", columns={"idParentFamily"})})
 * @ORM\Entity
 */
class RfqFamily
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idFamily", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idfamily;

    /**
     * @var string
     *
     * @ORM\Column(name="codeFamily", type="string", length=45, nullable=true)
     */
    private $codefamily;

    /**
     * @var string
     *
     * @ORM\Column(name="nameFamily", type="string", length=255, nullable=true)
     */
    private $namefamily;

    /**
     * @var string
     *
     * @ORM\Column(name="descFamily", type="string", length=255, nullable=true)
     */
    private $descfamily;

    /**
     * @var string
     *
     * @ORM\Column(name="imagePathFamily", type="string", length=255, nullable=true)
     */
    private $imagepathfamily;

    /**
     * @var string
     *
     * @ORM\Column(name="iconePathFamily", type="string", length=255, nullable=true)
     */
    private $iconepathfamily;

    /**
     * @var integer
     *
     * @ORM\Column(name="numOrderFamily", type="integer", nullable=true)
     */
    private $numorderfamily;

    /**
     * @var boolean
     *
     * @ORM\Column(name="enabledFamily", type="boolean", nullable=true)
     */
    private $enabledfamily = '1';

    /**
     * @var integer
     *
     * @ORM\Column(name="isShowInCatalogue", type="integer", nullable=true)
     */
    private $isshowincatalogue = '1';

    /**
     * @var integer
     *
     * @ORM\Column(name="delaiLivraison", type="integer", nullable=false)
     */
    private $delailivraison = '0';

    /**
     * @var \Admin\Entity\RfqFamily
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqFamily")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idParentFamily", referencedColumnName="idFamily")
     * })
     */
    private $idparentfamily;



    /**
     * Get idfamily
     *
     * @return integer
     */
    public function getIdfamily()
    {
        return $this->idfamily;
    }

    /**
     * Set codefamily
     *
     * @param string $codefamily
     *
     * @return RfqFamily
     */
    public function setCodefamily($codefamily)
    {
        $this->codefamily = $codefamily;

        return $this;
    }

    /**
     * Get codefamily
     *
     * @return string
     */
    public function getCodefamily()
    {
        return $this->codefamily;
    }

    /**
     * Set namefamily
     *
     * @param string $namefamily
     *
     * @return RfqFamily
     */
    public function setNamefamily($namefamily)
    {
        $this->namefamily = $namefamily;

        return $this;
    }

    /**
     * Get namefamily
     *
     * @return string
     */
    public function getNamefamily()
    {
        return $this->namefamily;
    }

    /**
     * Set descfamily
     *
     * @param string $descfamily
     *
     * @return RfqFamily
     */
    public function setDescfamily($descfamily)
    {
        $this->descfamily = $descfamily;

        return $this;
    }

    /**
     * Get descfamily
     *
     * @return string
     */
    public function getDescfamily()
    {
        return $this->descfamily;
    }

    /**
     * Set imagepathfamily
     *
     * @param string $imagepathfamily
     *
     * @return RfqFamily
     */
    public function setImagepathfamily($imagepathfamily)
    {
        $this->imagepathfamily = $imagepathfamily;

        return $this;
    }

    /**
     * Get imagepathfamily
     *
     * @return string
     */
    public function getImagepathfamily()
    {
        return $this->imagepathfamily;
    }

    /**
     * Set iconepathfamily
     *
     * @param string $iconepathfamily
     *
     * @return RfqFamily
     */
    public function setIconepathfamily($iconepathfamily)
    {
        $this->iconepathfamily = $iconepathfamily;

        return $this;
    }

    /**
     * Get iconepathfamily
     *
     * @return string
     */
    public function getIconepathfamily()
    {
        return $this->iconepathfamily;
    }

    /**
     * Set numorderfamily
     *
     * @param integer $numorderfamily
     *
     * @return RfqFamily
     */
    public function setNumorderfamily($numorderfamily)
    {
        $this->numorderfamily = $numorderfamily;

        return $this;
    }

    /**
     * Get numorderfamily
     *
     * @return integer
     */
    public function getNumorderfamily()
    {
        return $this->numorderfamily;
    }

    /**
     * Set enabledfamily
     *
     * @param boolean $enabledfamily
     *
     * @return RfqFamily
     */
    public function setEnabledfamily($enabledfamily)
    {
        $this->enabledfamily = $enabledfamily;

        return $this;
    }

    /**
     * Get enabledfamily
     *
     * @return boolean
     */
    public function getEnabledfamily()
    {
        return $this->enabledfamily;
    }

    /**
     * Set isshowincatalogue
     *
     * @param integer $isshowincatalogue
     *
     * @return RfqFamily
     */
    public function setIsshowincatalogue($isshowincatalogue)
    {
        $this->isshowincatalogue = $isshowincatalogue;

        return $this;
    }

    /**
     * Get isshowincatalogue
     *
     * @return integer
     */
    public function getIsshowincatalogue()
    {
        return $this->isshowincatalogue;
    }

    /**
     * Set delailivraison
     *
     * @param integer $delailivraison
     *
     * @return RfqFamily
     */
    public function setDelailivraison($delailivraison)
    {
        $this->delailivraison = $delailivraison;

        return $this;
    }

    /**
     * Get delailivraison
     *
     * @return integer
     */
    public function getDelailivraison()
    {
        return $this->delailivraison;
    }

    /**
     * Set idparentfamily
     *
     * @param \Admin\Entity\RfqFamily $idparentfamily
     *
     * @return RfqFamily
     */
    public function setIdparentfamily(\Admin\Entity\RfqFamily $idparentfamily = null)
    {
        $this->idparentfamily = $idparentfamily;

        return $this;
    }

    /**
     * Get idparentfamily
     *
     * @return \Admin\Entity\RfqFamily
     */
    public function getIdparentfamily()
    {
        return $this->idparentfamily;
    }
}
