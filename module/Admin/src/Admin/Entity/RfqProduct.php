<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqProduct
 *
 * @ORM\Table(name="rfq_product", indexes={@ORM\Index(name="idFkFamily", columns={"idFkFamily"})})
 * @ORM\Entity
 */
class RfqProduct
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
     * @ORM\Column(name="codeProduct", type="string", length=45, nullable=true)
     */
    private $codeproduct;

    /**
     * @var string
     *
     * @ORM\Column(name="descProduct", type="string", length=255, nullable=true)
     */
    private $descproduct;

    /**
     * @var string
     *
     * @ORM\Column(name="nameProduct", type="string", length=255, nullable=true)
     */
    private $nameproduct;

    /**
     * @var string
     *
     * @ORM\Column(name="intraprintCodeProduct", type="string", length=45, nullable=true)
     */
    private $intraprintcodeproduct;

    /**
     * @var string
     *
     * @ORM\Column(name="imagePathProduct", type="string", length=255, nullable=true)
     */
    private $imagepathproduct;

    /**
     * @var integer
     *
     * @ORM\Column(name="numOrderProduct", type="integer", nullable=true)
     */
    private $numorderproduct;

    /**
     * @var string
     *
     * @ORM\Column(name="typeProduct", type="string", length=45, nullable=true)
     */
    private $typeproduct;

    /**
     * @var integer
     *
     * @ORM\Column(name="nbElementProduct", type="integer", nullable=true)
     */
    private $nbelementproduct;

    /**
     * @var boolean
     *
     * @ORM\Column(name="enabledProduct", type="boolean", nullable=true)
     */
    private $enabledproduct;

    /**
     * @var string
     *
     * @ORM\Column(name="establishementProduct", type="string", length=45, nullable=true)
     */
    private $establishementproduct = 'E';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isBestSellersProduct", type="boolean", nullable=true)
     */
    private $isbestsellersproduct = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="estimateModelNumber", type="string", length=45, nullable=true)
     */
    private $estimatemodelnumber;

    /**
     * @var string
     *
     * @ORM\Column(name="priceModel", type="decimal", precision=11, scale=0, nullable=false)
     */
    private $pricemodel = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="manageFormatOuvert", type="boolean", nullable=false)
     */
    private $manageformatouvert = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isUpdateNbPli", type="boolean", nullable=false)
     */
    private $isupdatenbpli = '1';

    /**
     * @var string
     *
     * @ORM\Column(name="delai", type="string", length=45, nullable=true)
     */
    private $delai;

    /**
     * @var string
     *
     * @ORM\Column(name="detailspaoProduct", type="text", length=65535, nullable=true)
     */
    private $detailspaoproduct;

    /**
     * @var string
     *
     * @ORM\Column(name="estimateModelXmlData", type="text", length=65535, nullable=true)
     */
    private $estimatemodelxmldata;

    /**
     * @var boolean
     *
     * @ORM\Column(name="gestionRainage", type="boolean", nullable=false)
     */
    private $gestionrainage = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isActiveNbModel", type="boolean", nullable=false)
     */
    private $isactivenbmodel = '1';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isShowAutreAssemblageFaconnange", type="boolean", nullable=false)
     */
    private $isshowautreassemblagefaconnange = '1';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isShowAutreFinition", type="boolean", nullable=false)
     */
    private $isshowautrefinition = '1';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isGeneric", type="boolean", nullable=false)
     */
    private $isgeneric = '0';

    /**
     * @var \Admin\Entity\RfqFamily
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqFamily")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkFamily", referencedColumnName="idFamily")
     * })
     */
    private $idfkfamily;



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
     * Set codeproduct
     *
     * @param string $codeproduct
     *
     * @return RfqProduct
     */
    public function setCodeproduct($codeproduct)
    {
        $this->codeproduct = $codeproduct;

        return $this;
    }

    /**
     * Get codeproduct
     *
     * @return string
     */
    public function getCodeproduct()
    {
        return $this->codeproduct;
    }

    /**
     * Set descproduct
     *
     * @param string $descproduct
     *
     * @return RfqProduct
     */
    public function setDescproduct($descproduct)
    {
        $this->descproduct = $descproduct;

        return $this;
    }

    /**
     * Get descproduct
     *
     * @return string
     */
    public function getDescproduct()
    {
        return $this->descproduct;
    }

    /**
     * Set nameproduct
     *
     * @param string $nameproduct
     *
     * @return RfqProduct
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
     * Set intraprintcodeproduct
     *
     * @param string $intraprintcodeproduct
     *
     * @return RfqProduct
     */
    public function setIntraprintcodeproduct($intraprintcodeproduct)
    {
        $this->intraprintcodeproduct = $intraprintcodeproduct;

        return $this;
    }

    /**
     * Get intraprintcodeproduct
     *
     * @return string
     */
    public function getIntraprintcodeproduct()
    {
        return $this->intraprintcodeproduct;
    }

    /**
     * Set imagepathproduct
     *
     * @param string $imagepathproduct
     *
     * @return RfqProduct
     */
    public function setImagepathproduct($imagepathproduct)
    {
        $this->imagepathproduct = $imagepathproduct;

        return $this;
    }

    /**
     * Get imagepathproduct
     *
     * @return string
     */
    public function getImagepathproduct()
    {
        return $this->imagepathproduct;
    }

    /**
     * Set numorderproduct
     *
     * @param integer $numorderproduct
     *
     * @return RfqProduct
     */
    public function setNumorderproduct($numorderproduct)
    {
        $this->numorderproduct = $numorderproduct;

        return $this;
    }

    /**
     * Get numorderproduct
     *
     * @return integer
     */
    public function getNumorderproduct()
    {
        return $this->numorderproduct;
    }

    /**
     * Set typeproduct
     *
     * @param string $typeproduct
     *
     * @return RfqProduct
     */
    public function setTypeproduct($typeproduct)
    {
        $this->typeproduct = $typeproduct;

        return $this;
    }

    /**
     * Get typeproduct
     *
     * @return string
     */
    public function getTypeproduct()
    {
        return $this->typeproduct;
    }

    /**
     * Set nbelementproduct
     *
     * @param integer $nbelementproduct
     *
     * @return RfqProduct
     */
    public function setNbelementproduct($nbelementproduct)
    {
        $this->nbelementproduct = $nbelementproduct;

        return $this;
    }

    /**
     * Get nbelementproduct
     *
     * @return integer
     */
    public function getNbelementproduct()
    {
        return $this->nbelementproduct;
    }

    /**
     * Set enabledproduct
     *
     * @param boolean $enabledproduct
     *
     * @return RfqProduct
     */
    public function setEnabledproduct($enabledproduct)
    {
        $this->enabledproduct = $enabledproduct;

        return $this;
    }

    /**
     * Get enabledproduct
     *
     * @return boolean
     */
    public function getEnabledproduct()
    {
        return $this->enabledproduct;
    }

    /**
     * Set establishementproduct
     *
     * @param string $establishementproduct
     *
     * @return RfqProduct
     */
    public function setEstablishementproduct($establishementproduct)
    {
        $this->establishementproduct = $establishementproduct;

        return $this;
    }

    /**
     * Get establishementproduct
     *
     * @return string
     */
    public function getEstablishementproduct()
    {
        return $this->establishementproduct;
    }

    /**
     * Set isbestsellersproduct
     *
     * @param boolean $isbestsellersproduct
     *
     * @return RfqProduct
     */
    public function setIsbestsellersproduct($isbestsellersproduct)
    {
        $this->isbestsellersproduct = $isbestsellersproduct;

        return $this;
    }

    /**
     * Get isbestsellersproduct
     *
     * @return boolean
     */
    public function getIsbestsellersproduct()
    {
        return $this->isbestsellersproduct;
    }

    /**
     * Set estimatemodelnumber
     *
     * @param string $estimatemodelnumber
     *
     * @return RfqProduct
     */
    public function setEstimatemodelnumber($estimatemodelnumber)
    {
        $this->estimatemodelnumber = $estimatemodelnumber;

        return $this;
    }

    /**
     * Get estimatemodelnumber
     *
     * @return string
     */
    public function getEstimatemodelnumber()
    {
        return $this->estimatemodelnumber;
    }

    /**
     * Set pricemodel
     *
     * @param string $pricemodel
     *
     * @return RfqProduct
     */
    public function setPricemodel($pricemodel)
    {
        $this->pricemodel = $pricemodel;

        return $this;
    }

    /**
     * Get pricemodel
     *
     * @return string
     */
    public function getPricemodel()
    {
        return $this->pricemodel;
    }

    /**
     * Set manageformatouvert
     *
     * @param boolean $manageformatouvert
     *
     * @return RfqProduct
     */
    public function setManageformatouvert($manageformatouvert)
    {
        $this->manageformatouvert = $manageformatouvert;

        return $this;
    }

    /**
     * Get manageformatouvert
     *
     * @return boolean
     */
    public function getManageformatouvert()
    {
        return $this->manageformatouvert;
    }

    /**
     * Set isupdatenbpli
     *
     * @param boolean $isupdatenbpli
     *
     * @return RfqProduct
     */
    public function setIsupdatenbpli($isupdatenbpli)
    {
        $this->isupdatenbpli = $isupdatenbpli;

        return $this;
    }

    /**
     * Get isupdatenbpli
     *
     * @return boolean
     */
    public function getIsupdatenbpli()
    {
        return $this->isupdatenbpli;
    }

    /**
     * Set delai
     *
     * @param string $delai
     *
     * @return RfqProduct
     */
    public function setDelai($delai)
    {
        $this->delai = $delai;

        return $this;
    }

    /**
     * Get delai
     *
     * @return string
     */
    public function getDelai()
    {
        return $this->delai;
    }

    /**
     * Set detailspaoproduct
     *
     * @param string $detailspaoproduct
     *
     * @return RfqProduct
     */
    public function setDetailspaoproduct($detailspaoproduct)
    {
        $this->detailspaoproduct = $detailspaoproduct;

        return $this;
    }

    /**
     * Get detailspaoproduct
     *
     * @return string
     */
    public function getDetailspaoproduct()
    {
        return $this->detailspaoproduct;
    }

    /**
     * Set estimatemodelxmldata
     *
     * @param string $estimatemodelxmldata
     *
     * @return RfqProduct
     */
    public function setEstimatemodelxmldata($estimatemodelxmldata)
    {
        $this->estimatemodelxmldata = $estimatemodelxmldata;

        return $this;
    }

    /**
     * Get estimatemodelxmldata
     *
     * @return string
     */
    public function getEstimatemodelxmldata()
    {
        return $this->estimatemodelxmldata;
    }

    /**
     * Set gestionrainage
     *
     * @param boolean $gestionrainage
     *
     * @return RfqProduct
     */
    public function setGestionrainage($gestionrainage)
    {
        $this->gestionrainage = $gestionrainage;

        return $this;
    }

    /**
     * Get gestionrainage
     *
     * @return boolean
     */
    public function getGestionrainage()
    {
        return $this->gestionrainage;
    }

    /**
     * Set isactivenbmodel
     *
     * @param boolean $isactivenbmodel
     *
     * @return RfqProduct
     */
    public function setIsactivenbmodel($isactivenbmodel)
    {
        $this->isactivenbmodel = $isactivenbmodel;

        return $this;
    }

    /**
     * Get isactivenbmodel
     *
     * @return boolean
     */
    public function getIsactivenbmodel()
    {
        return $this->isactivenbmodel;
    }

    /**
     * Set isshowautreassemblagefaconnange
     *
     * @param boolean $isshowautreassemblagefaconnange
     *
     * @return RfqProduct
     */
    public function setIsshowautreassemblagefaconnange($isshowautreassemblagefaconnange)
    {
        $this->isshowautreassemblagefaconnange = $isshowautreassemblagefaconnange;

        return $this;
    }

    /**
     * Get isshowautreassemblagefaconnange
     *
     * @return boolean
     */
    public function getIsshowautreassemblagefaconnange()
    {
        return $this->isshowautreassemblagefaconnange;
    }

    /**
     * Set isshowautrefinition
     *
     * @param boolean $isshowautrefinition
     *
     * @return RfqProduct
     */
    public function setIsshowautrefinition($isshowautrefinition)
    {
        $this->isshowautrefinition = $isshowautrefinition;

        return $this;
    }

    /**
     * Get isshowautrefinition
     *
     * @return boolean
     */
    public function getIsshowautrefinition()
    {
        return $this->isshowautrefinition;
    }

    /**
     * Set isgeneric
     *
     * @param boolean $isgeneric
     *
     * @return RfqProduct
     */
    public function setIsgeneric($isgeneric)
    {
        $this->isgeneric = $isgeneric;

        return $this;
    }

    /**
     * Get isgeneric
     *
     * @return boolean
     */
    public function getIsgeneric()
    {
        return $this->isgeneric;
    }

    /**
     * Set idfkfamily
     *
     * @param \Admin\Entity\RfqFamily $idfkfamily
     *
     * @return RfqProduct
     */
    public function setIdfkfamily(\Admin\Entity\RfqFamily $idfkfamily = null)
    {
        $this->idfkfamily = $idfkfamily;

        return $this;
    }

    /**
     * Get idfkfamily
     *
     * @return \Admin\Entity\RfqFamily
     */
    public function getIdfkfamily()
    {
        return $this->idfkfamily;
    }
}
