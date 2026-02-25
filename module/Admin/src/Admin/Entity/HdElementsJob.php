<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdElementsJob
 *
 * @ORM\Table(name="hd_elements_job", indexes={@ORM\Index(name="fk_hd_elements_job_hd_job_idx", columns={"idfkjob"})})
 * @ORM\Entity
 */
class HdElementsJob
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
     * @ORM\Column(name="elementIdDevis", type="bigint", nullable=true)
     */
    private $elementiddevis;

    /**
     * @var string
     *
     * @ORM\Column(name="elementTitle", type="string", length=255, nullable=true)
     */
    private $elementtitle;

    /**
     * @var string
     *
     * @ORM\Column(name="txtFormat", type="text", length=65535, nullable=true)
     */
    private $txtformat;

    /**
     * @var string
     *
     * @ORM\Column(name="txtSupport", type="text", length=65535, nullable=true)
     */
    private $txtsupport;

    /**
     * @var string
     *
     * @ORM\Column(name="txtGrammage", type="string", length=45, nullable=true)
     */
    private $txtgrammage;

    /**
     * @var string
     *
     * @ORM\Column(name="txtAutreSupport", type="text", length=65535, nullable=true)
     */
    private $txtautresupport;

    /**
     * @var string
     *
     * @ORM\Column(name="txtPrint", type="text", length=65535, nullable=true)
     */
    private $txtprint;

    /**
     * @var string
     *
     * @ORM\Column(name="txtFaconnage", type="text", length=65535, nullable=true)
     */
    private $txtfaconnage;

    /**
     * @var string
     *
     * @ORM\Column(name="txtFinition", type="text", length=65535, nullable=true)
     */
    private $txtfinition;

    /**
     * @var string
     *
     * @ORM\Column(name="txtOptionsDesc", type="text", length=65535, nullable=true)
     */
    private $txtoptionsdesc;

    /**
     * @var string
     *
     * @ORM\Column(name="txtElementDescription", type="text", length=65535, nullable=true)
     */
    private $txtelementdescription;

    /**
     * @var string
     *
     * @ORM\Column(name="NumElem", type="string", length=255, nullable=true)
     */
    private $numelem;

    /**
     * @var \Admin\Entity\Job
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Job")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfkjob", referencedColumnName="idJob")
     * })
     */
    private $idfkjob;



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
     * Set elementiddevis
     *
     * @param integer $elementiddevis
     *
     * @return HdElementsJob
     */
    public function setElementiddevis($elementiddevis)
    {
        $this->elementiddevis = $elementiddevis;

        return $this;
    }

    /**
     * Get elementiddevis
     *
     * @return integer
     */
    public function getElementiddevis()
    {
        return $this->elementiddevis;
    }

    /**
     * Set elementtitle
     *
     * @param string $elementtitle
     *
     * @return HdElementsJob
     */
    public function setElementtitle($elementtitle)
    {
        $this->elementtitle = $elementtitle;

        return $this;
    }

    /**
     * Get elementtitle
     *
     * @return string
     */
    public function getElementtitle()
    {
        return $this->elementtitle;
    }

    /**
     * Set txtformat
     *
     * @param string $txtformat
     *
     * @return HdElementsJob
     */
    public function setTxtformat($txtformat)
    {
        $this->txtformat = $txtformat;

        return $this;
    }

    /**
     * Get txtformat
     *
     * @return string
     */
    public function getTxtformat()
    {
        return $this->txtformat;
    }

    /**
     * Set txtsupport
     *
     * @param string $txtsupport
     *
     * @return HdElementsJob
     */
    public function setTxtsupport($txtsupport)
    {
        $this->txtsupport = $txtsupport;

        return $this;
    }

    /**
     * Get txtsupport
     *
     * @return string
     */
    public function getTxtsupport()
    {
        return $this->txtsupport;
    }

    /**
     * Set txtgrammage
     *
     * @param string $txtgrammage
     *
     * @return HdElementsJob
     */
    public function setTxtgrammage($txtgrammage)
    {
        $this->txtgrammage = $txtgrammage;

        return $this;
    }

    /**
     * Get txtgrammage
     *
     * @return string
     */
    public function getTxtgrammage()
    {
        return $this->txtgrammage;
    }

    /**
     * Set txtautresupport
     *
     * @param string $txtautresupport
     *
     * @return HdElementsJob
     */
    public function setTxtautresupport($txtautresupport)
    {
        $this->txtautresupport = $txtautresupport;

        return $this;
    }

    /**
     * Get txtautresupport
     *
     * @return string
     */
    public function getTxtautresupport()
    {
        return $this->txtautresupport;
    }

    /**
     * Set txtprint
     *
     * @param string $txtprint
     *
     * @return HdElementsJob
     */
    public function setTxtprint($txtprint)
    {
        $this->txtprint = $txtprint;

        return $this;
    }

    /**
     * Get txtprint
     *
     * @return string
     */
    public function getTxtprint()
    {
        return $this->txtprint;
    }

    /**
     * Set txtfaconnage
     *
     * @param string $txtfaconnage
     *
     * @return HdElementsJob
     */
    public function setTxtfaconnage($txtfaconnage)
    {
        $this->txtfaconnage = $txtfaconnage;

        return $this;
    }

    /**
     * Get txtfaconnage
     *
     * @return string
     */
    public function getTxtfaconnage()
    {
        return $this->txtfaconnage;
    }

    /**
     * Set txtfinition
     *
     * @param string $txtfinition
     *
     * @return HdElementsJob
     */
    public function setTxtfinition($txtfinition)
    {
        $this->txtfinition = $txtfinition;

        return $this;
    }

    /**
     * Get txtfinition
     *
     * @return string
     */
    public function getTxtfinition()
    {
        return $this->txtfinition;
    }

    /**
     * Set txtoptionsdesc
     *
     * @param string $txtoptionsdesc
     *
     * @return HdElementsJob
     */
    public function setTxtoptionsdesc($txtoptionsdesc)
    {
        $this->txtoptionsdesc = $txtoptionsdesc;

        return $this;
    }

    /**
     * Get txtoptionsdesc
     *
     * @return string
     */
    public function getTxtoptionsdesc()
    {
        return $this->txtoptionsdesc;
    }

    /**
     * Set txtelementdescription
     *
     * @param string $txtelementdescription
     *
     * @return HdElementsJob
     */
    public function setTxtelementdescription($txtelementdescription)
    {
        $this->txtelementdescription = $txtelementdescription;

        return $this;
    }

    /**
     * Get txtelementdescription
     *
     * @return string
     */
    public function getTxtelementdescription()
    {
        return $this->txtelementdescription;
    }

    /**
     * Set numelem
     *
     * @param string $numelem
     *
     * @return HdElementsJob
     */
    public function setNumelem($numelem)
    {
        $this->numelem = $numelem;

        return $this;
    }

    /**
     * Get numelem
     *
     * @return string
     */
    public function getNumelem()
    {
        return $this->numelem;
    }

    /**
     * Set idfkjob
     *
     * @param \Admin\Entity\Job $idfkjob
     *
     * @return HdElementsJob
     */
    public function setIdfkjob(\Admin\Entity\Job $idfkjob = null)
    {
        $this->idfkjob = $idfkjob;

        return $this;
    }

    /**
     * Get idfkjob
     *
     * @return \Admin\Entity\Job
     */
    public function getIdfkjob()
    {
        return $this->idfkjob;
    }
}
