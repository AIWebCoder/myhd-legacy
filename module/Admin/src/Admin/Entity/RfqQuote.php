<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqQuote
 *
 * @ORM\Table(name="rfq_quote", indexes={@ORM\Index(name="idFkUser", columns={"idFkUser"})})
 * @ORM\Entity
 */
class RfqQuote
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idQuote", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idquote;

    /**
     * @var integer
     *
     * @ORM\Column(name="sequence", type="bigint", nullable=true)
     */
    private $sequence;

    /**
     * @var integer
     *
     * @ORM\Column(name="estimate", type="bigint", nullable=true)
     */
    private $estimate;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="expected", type="datetime", nullable=true)
     */
    private $expected;

    /**
     * @var integer
     *
     * @ORM\Column(name="varNo", type="integer", nullable=true)
     */
    private $varno;

    /**
     * @var string
     *
     * @ORM\Column(name="estimateStatus", type="string", length=255, nullable=true)
     */
    private $estimatestatus;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantity", type="bigint", nullable=true)
     */
    private $quantity;

    /**
     * @var string
     *
     * @ORM\Column(name="currency", type="string", length=45, nullable=true)
     */
    private $currency;

    /**
     * @var string
     *
     * @ORM\Column(name="price", type="decimal", precision=10, scale=0, nullable=true)
     */
    private $price;

    /**
     * @var string
     *
     * @ORM\Column(name="thousand", type="decimal", precision=10, scale=0, nullable=true)
     */
    private $thousand;

    /**
     * @var float
     *
     * @ORM\Column(name="averageMarginRate", type="float", precision=10, scale=0, nullable=true)
     */
    private $averagemarginrate;

    /**
     * @var integer
     *
     * @ORM\Column(name="incRedRate", type="bigint", nullable=true)
     */
    private $incredrate;

    /**
     * @var string
     *
     * @ORM\Column(name="totalFixedCostingPrice", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $totalfixedcostingprice;

    /**
     * @var string
     *
     * @ORM\Column(name="totalVariableCostingPrice", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $totalvariablecostingprice;

    /**
     * @var string
     *
     * @ORM\Column(name="totalFixedSalesPrice", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $totalfixedsalesprice;

    /**
     * @var string
     *
     * @ORM\Column(name="totalVariableSalesPrice", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $totalvariablesalesprice;

    /**
     * @var integer
     *
     * @ORM\Column(name="marginSeq", type="bigint", nullable=true)
     */
    private $marginseq;

    /**
     * @var string
     *
     * @ORM\Column(name="thirdPartyCode", type="string", length=255, nullable=true)
     */
    private $thirdpartycode;

    /**
     * @var string
     *
     * @ORM\Column(name="estimateletterbody", type="text", length=65535, nullable=true)
     */
    private $estimateletterbody;

    /**
     * @var string
     *
     * @ORM\Column(name="productCode", type="string", length=45, nullable=true)
     */
    private $productcode;

    /**
     * @var string
     *
     * @ORM\Column(name="estimator", type="string", length=45, nullable=true)
     */
    private $estimator;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="string", length=255, nullable=true)
     */
    private $description;

    /**
     * @var string
     *
     * @ORM\Column(name="notes", type="string", length=45, nullable=true)
     */
    private $notes;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateQuote", type="datetime", nullable=true)
     */
    private $datequote;

    /**
     * @var string
     *
     * @ORM\Column(name="representative", type="string", length=45, nullable=true)
     */
    private $representative;

    /**
     * @var integer
     *
     * @ORM\Column(name="contactseq", type="integer", nullable=true)
     */
    private $contactseq;

    /**
     * @var string
     *
     * @ORM\Column(name="contactName", type="string", length=255, nullable=true)
     */
    private $contactname;

    /**
     * @var string
     *
     * @ORM\Column(name="jobNumber", type="string", length=45, nullable=true)
     */
    private $jobnumber;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="modificationDate", type="datetime", nullable=true)
     */
    private $modificationdate;

    /**
     * @var \Admin\Entity\User
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\User")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkUser", referencedColumnName="idUser")
     * })
     */
    private $idfkuser;



    /**
     * Get idquote
     *
     * @return integer
     */
    public function getIdquote()
    {
        return $this->idquote;
    }

    /**
     * Set sequence
     *
     * @param integer $sequence
     *
     * @return RfqQuote
     */
    public function setSequence($sequence)
    {
        $this->sequence = $sequence;

        return $this;
    }

    /**
     * Get sequence
     *
     * @return integer
     */
    public function getSequence()
    {
        return $this->sequence;
    }

    /**
     * Set estimate
     *
     * @param integer $estimate
     *
     * @return RfqQuote
     */
    public function setEstimate($estimate)
    {
        $this->estimate = $estimate;

        return $this;
    }

    /**
     * Get estimate
     *
     * @return integer
     */
    public function getEstimate()
    {
        return $this->estimate;
    }

    /**
     * Set expected
     *
     * @param \DateTime $expected
     *
     * @return RfqQuote
     */
    public function setExpected($expected)
    {
        $this->expected = $expected;

        return $this;
    }

    /**
     * Get expected
     *
     * @return \DateTime
     */
    public function getExpected()
    {
        return $this->expected;
    }

    /**
     * Set varno
     *
     * @param integer $varno
     *
     * @return RfqQuote
     */
    public function setVarno($varno)
    {
        $this->varno = $varno;

        return $this;
    }

    /**
     * Get varno
     *
     * @return integer
     */
    public function getVarno()
    {
        return $this->varno;
    }

    /**
     * Set estimatestatus
     *
     * @param string $estimatestatus
     *
     * @return RfqQuote
     */
    public function setEstimatestatus($estimatestatus)
    {
        $this->estimatestatus = $estimatestatus;

        return $this;
    }

    /**
     * Get estimatestatus
     *
     * @return string
     */
    public function getEstimatestatus()
    {
        return $this->estimatestatus;
    }

    /**
     * Set quantity
     *
     * @param integer $quantity
     *
     * @return RfqQuote
     */
    public function setQuantity($quantity)
    {
        $this->quantity = $quantity;

        return $this;
    }

    /**
     * Get quantity
     *
     * @return integer
     */
    public function getQuantity()
    {
        return $this->quantity;
    }

    /**
     * Set currency
     *
     * @param string $currency
     *
     * @return RfqQuote
     */
    public function setCurrency($currency)
    {
        $this->currency = $currency;

        return $this;
    }

    /**
     * Get currency
     *
     * @return string
     */
    public function getCurrency()
    {
        return $this->currency;
    }

    /**
     * Set price
     *
     * @param string $price
     *
     * @return RfqQuote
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
     * Set thousand
     *
     * @param string $thousand
     *
     * @return RfqQuote
     */
    public function setThousand($thousand)
    {
        $this->thousand = $thousand;

        return $this;
    }

    /**
     * Get thousand
     *
     * @return string
     */
    public function getThousand()
    {
        return $this->thousand;
    }

    /**
     * Set averagemarginrate
     *
     * @param float $averagemarginrate
     *
     * @return RfqQuote
     */
    public function setAveragemarginrate($averagemarginrate)
    {
        $this->averagemarginrate = $averagemarginrate;

        return $this;
    }

    /**
     * Get averagemarginrate
     *
     * @return float
     */
    public function getAveragemarginrate()
    {
        return $this->averagemarginrate;
    }

    /**
     * Set incredrate
     *
     * @param integer $incredrate
     *
     * @return RfqQuote
     */
    public function setIncredrate($incredrate)
    {
        $this->incredrate = $incredrate;

        return $this;
    }

    /**
     * Get incredrate
     *
     * @return integer
     */
    public function getIncredrate()
    {
        return $this->incredrate;
    }

    /**
     * Set totalfixedcostingprice
     *
     * @param string $totalfixedcostingprice
     *
     * @return RfqQuote
     */
    public function setTotalfixedcostingprice($totalfixedcostingprice)
    {
        $this->totalfixedcostingprice = $totalfixedcostingprice;

        return $this;
    }

    /**
     * Get totalfixedcostingprice
     *
     * @return string
     */
    public function getTotalfixedcostingprice()
    {
        return $this->totalfixedcostingprice;
    }

    /**
     * Set totalvariablecostingprice
     *
     * @param string $totalvariablecostingprice
     *
     * @return RfqQuote
     */
    public function setTotalvariablecostingprice($totalvariablecostingprice)
    {
        $this->totalvariablecostingprice = $totalvariablecostingprice;

        return $this;
    }

    /**
     * Get totalvariablecostingprice
     *
     * @return string
     */
    public function getTotalvariablecostingprice()
    {
        return $this->totalvariablecostingprice;
    }

    /**
     * Set totalfixedsalesprice
     *
     * @param string $totalfixedsalesprice
     *
     * @return RfqQuote
     */
    public function setTotalfixedsalesprice($totalfixedsalesprice)
    {
        $this->totalfixedsalesprice = $totalfixedsalesprice;

        return $this;
    }

    /**
     * Get totalfixedsalesprice
     *
     * @return string
     */
    public function getTotalfixedsalesprice()
    {
        return $this->totalfixedsalesprice;
    }

    /**
     * Set totalvariablesalesprice
     *
     * @param string $totalvariablesalesprice
     *
     * @return RfqQuote
     */
    public function setTotalvariablesalesprice($totalvariablesalesprice)
    {
        $this->totalvariablesalesprice = $totalvariablesalesprice;

        return $this;
    }

    /**
     * Get totalvariablesalesprice
     *
     * @return string
     */
    public function getTotalvariablesalesprice()
    {
        return $this->totalvariablesalesprice;
    }

    /**
     * Set marginseq
     *
     * @param integer $marginseq
     *
     * @return RfqQuote
     */
    public function setMarginseq($marginseq)
    {
        $this->marginseq = $marginseq;

        return $this;
    }

    /**
     * Get marginseq
     *
     * @return integer
     */
    public function getMarginseq()
    {
        return $this->marginseq;
    }

    /**
     * Set thirdpartycode
     *
     * @param string $thirdpartycode
     *
     * @return RfqQuote
     */
    public function setThirdpartycode($thirdpartycode)
    {
        $this->thirdpartycode = $thirdpartycode;

        return $this;
    }

    /**
     * Get thirdpartycode
     *
     * @return string
     */
    public function getThirdpartycode()
    {
        return $this->thirdpartycode;
    }

    /**
     * Set estimateletterbody
     *
     * @param string $estimateletterbody
     *
     * @return RfqQuote
     */
    public function setEstimateletterbody($estimateletterbody)
    {
        $this->estimateletterbody = $estimateletterbody;

        return $this;
    }

    /**
     * Get estimateletterbody
     *
     * @return string
     */
    public function getEstimateletterbody()
    {
        return $this->estimateletterbody;
    }

    /**
     * Set productcode
     *
     * @param string $productcode
     *
     * @return RfqQuote
     */
    public function setProductcode($productcode)
    {
        $this->productcode = $productcode;

        return $this;
    }

    /**
     * Get productcode
     *
     * @return string
     */
    public function getProductcode()
    {
        return $this->productcode;
    }

    /**
     * Set estimator
     *
     * @param string $estimator
     *
     * @return RfqQuote
     */
    public function setEstimator($estimator)
    {
        $this->estimator = $estimator;

        return $this;
    }

    /**
     * Get estimator
     *
     * @return string
     */
    public function getEstimator()
    {
        return $this->estimator;
    }

    /**
     * Set description
     *
     * @param string $description
     *
     * @return RfqQuote
     */
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Get description
     *
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set notes
     *
     * @param string $notes
     *
     * @return RfqQuote
     */
    public function setNotes($notes)
    {
        $this->notes = $notes;

        return $this;
    }

    /**
     * Get notes
     *
     * @return string
     */
    public function getNotes()
    {
        return $this->notes;
    }

    /**
     * Set datequote
     *
     * @param \DateTime $datequote
     *
     * @return RfqQuote
     */
    public function setDatequote($datequote)
    {
        $this->datequote = $datequote;

        return $this;
    }

    /**
     * Get datequote
     *
     * @return \DateTime
     */
    public function getDatequote()
    {
        return $this->datequote;
    }

    /**
     * Set representative
     *
     * @param string $representative
     *
     * @return RfqQuote
     */
    public function setRepresentative($representative)
    {
        $this->representative = $representative;

        return $this;
    }

    /**
     * Get representative
     *
     * @return string
     */
    public function getRepresentative()
    {
        return $this->representative;
    }

    /**
     * Set contactseq
     *
     * @param integer $contactseq
     *
     * @return RfqQuote
     */
    public function setContactseq($contactseq)
    {
        $this->contactseq = $contactseq;

        return $this;
    }

    /**
     * Get contactseq
     *
     * @return integer
     */
    public function getContactseq()
    {
        return $this->contactseq;
    }

    /**
     * Set contactname
     *
     * @param string $contactname
     *
     * @return RfqQuote
     */
    public function setContactname($contactname)
    {
        $this->contactname = $contactname;

        return $this;
    }

    /**
     * Get contactname
     *
     * @return string
     */
    public function getContactname()
    {
        return $this->contactname;
    }

    /**
     * Set jobnumber
     *
     * @param string $jobnumber
     *
     * @return RfqQuote
     */
    public function setJobnumber($jobnumber)
    {
        $this->jobnumber = $jobnumber;

        return $this;
    }

    /**
     * Get jobnumber
     *
     * @return string
     */
    public function getJobnumber()
    {
        return $this->jobnumber;
    }

    /**
     * Set modificationdate
     *
     * @param \DateTime $modificationdate
     *
     * @return RfqQuote
     */
    public function setModificationdate($modificationdate)
    {
        $this->modificationdate = $modificationdate;

        return $this;
    }

    /**
     * Get modificationdate
     *
     * @return \DateTime
     */
    public function getModificationdate()
    {
        return $this->modificationdate;
    }

    /**
     * Set idfkuser
     *
     * @param \Admin\Entity\User $idfkuser
     *
     * @return RfqQuote
     */
    public function setIdfkuser(\Admin\Entity\User $idfkuser = null)
    {
        $this->idfkuser = $idfkuser;

        return $this;
    }

    /**
     * Get idfkuser
     *
     * @return \Admin\Entity\User
     */
    public function getIdfkuser()
    {
        return $this->idfkuser;
    }
}
