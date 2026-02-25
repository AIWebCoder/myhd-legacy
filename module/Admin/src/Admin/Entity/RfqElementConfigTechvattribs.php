<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqElementConfigTechvattribs
 *
 * @ORM\Table(name="rfq_element_config_techvattribs", indexes={@ORM\Index(name="fk_rfq_element_config_techvattribs_rfg_element_config_techa_idx", columns={"idFkTechAttribs"})})
 * @ORM\Entity
 */
class RfqElementConfigTechvattribs
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idTechVattrib", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idtechvattrib;

    /**
     * @var string
     *
     * @ORM\Column(name="techVattribSeq", type="string", length=45, nullable=true)
     */
    private $techvattribseq;

    /**
     * @var string
     *
     * @ORM\Column(name="techVattribDesc", type="string", length=45, nullable=true)
     */
    private $techvattribdesc;

    /**
     * @var string
     *
     * @ORM\Column(name="techVattribType", type="string", length=45, nullable=true)
     */
    private $techvattribtype;

    /**
     * @var string
     *
     * @ORM\Column(name="techVattribValue", type="string", length=45, nullable=true)
     */
    private $techvattribvalue;

    /**
     * @var string
     *
     * @ORM\Column(name="techVattribLine", type="string", length=45, nullable=true)
     */
    private $techvattribline;

    /**
     * @var boolean
     *
     * @ORM\Column(name="techVattribSelected", type="boolean", nullable=true)
     */
    private $techvattribselected;

    /**
     * @var string
     *
     * @ORM\Column(name="techVattribLabel", type="string", length=255, nullable=true)
     */
    private $techvattriblabel;

    /**
     * @var string
     *
     * @ORM\Column(name="techVattribText", type="text", length=65535, nullable=true)
     */
    private $techvattribtext;

    /**
     * @var string
     *
     * @ORM\Column(name="techVattribNote", type="text", length=65535, nullable=true)
     */
    private $techvattribnote;

    /**
     * @var boolean
     *
     * @ORM\Column(name="defaultSelectedLine", type="boolean", nullable=true)
     */
    private $defaultselectedline;

    /**
     * @var \Admin\Entity\RfqElementConfigTechattribs
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqElementConfigTechattribs")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkTechAttribs", referencedColumnName="idTechAttrib")
     * })
     */
    private $idfktechattribs;



    /**
     * Get idtechvattrib
     *
     * @return integer
     */
    public function getIdtechvattrib()
    {
        return $this->idtechvattrib;
    }

    /**
     * Set techvattribseq
     *
     * @param string $techvattribseq
     *
     * @return RfqElementConfigTechvattribs
     */
    public function setTechvattribseq($techvattribseq)
    {
        $this->techvattribseq = $techvattribseq;

        return $this;
    }

    /**
     * Get techvattribseq
     *
     * @return string
     */
    public function getTechvattribseq()
    {
        return $this->techvattribseq;
    }

    /**
     * Set techvattribdesc
     *
     * @param string $techvattribdesc
     *
     * @return RfqElementConfigTechvattribs
     */
    public function setTechvattribdesc($techvattribdesc)
    {
        $this->techvattribdesc = $techvattribdesc;

        return $this;
    }

    /**
     * Get techvattribdesc
     *
     * @return string
     */
    public function getTechvattribdesc()
    {
        return $this->techvattribdesc;
    }

    /**
     * Set techvattribtype
     *
     * @param string $techvattribtype
     *
     * @return RfqElementConfigTechvattribs
     */
    public function setTechvattribtype($techvattribtype)
    {
        $this->techvattribtype = $techvattribtype;

        return $this;
    }

    /**
     * Get techvattribtype
     *
     * @return string
     */
    public function getTechvattribtype()
    {
        return $this->techvattribtype;
    }

    /**
     * Set techvattribvalue
     *
     * @param string $techvattribvalue
     *
     * @return RfqElementConfigTechvattribs
     */
    public function setTechvattribvalue($techvattribvalue)
    {
        $this->techvattribvalue = $techvattribvalue;

        return $this;
    }

    /**
     * Get techvattribvalue
     *
     * @return string
     */
    public function getTechvattribvalue()
    {
        return $this->techvattribvalue;
    }

    /**
     * Set techvattribline
     *
     * @param string $techvattribline
     *
     * @return RfqElementConfigTechvattribs
     */
    public function setTechvattribline($techvattribline)
    {
        $this->techvattribline = $techvattribline;

        return $this;
    }

    /**
     * Get techvattribline
     *
     * @return string
     */
    public function getTechvattribline()
    {
        return $this->techvattribline;
    }

    /**
     * Set techvattribselected
     *
     * @param boolean $techvattribselected
     *
     * @return RfqElementConfigTechvattribs
     */
    public function setTechvattribselected($techvattribselected)
    {
        $this->techvattribselected = $techvattribselected;

        return $this;
    }

    /**
     * Get techvattribselected
     *
     * @return boolean
     */
    public function getTechvattribselected()
    {
        return $this->techvattribselected;
    }

    /**
     * Set techvattriblabel
     *
     * @param string $techvattriblabel
     *
     * @return RfqElementConfigTechvattribs
     */
    public function setTechvattriblabel($techvattriblabel)
    {
        $this->techvattriblabel = $techvattriblabel;

        return $this;
    }

    /**
     * Get techvattriblabel
     *
     * @return string
     */
    public function getTechvattriblabel()
    {
        return $this->techvattriblabel;
    }

    /**
     * Set techvattribtext
     *
     * @param string $techvattribtext
     *
     * @return RfqElementConfigTechvattribs
     */
    public function setTechvattribtext($techvattribtext)
    {
        $this->techvattribtext = $techvattribtext;

        return $this;
    }

    /**
     * Get techvattribtext
     *
     * @return string
     */
    public function getTechvattribtext()
    {
        return $this->techvattribtext;
    }

    /**
     * Set techvattribnote
     *
     * @param string $techvattribnote
     *
     * @return RfqElementConfigTechvattribs
     */
    public function setTechvattribnote($techvattribnote)
    {
        $this->techvattribnote = $techvattribnote;

        return $this;
    }

    /**
     * Get techvattribnote
     *
     * @return string
     */
    public function getTechvattribnote()
    {
        return $this->techvattribnote;
    }

    /**
     * Set defaultselectedline
     *
     * @param boolean $defaultselectedline
     *
     * @return RfqElementConfigTechvattribs
     */
    public function setDefaultselectedline($defaultselectedline)
    {
        $this->defaultselectedline = $defaultselectedline;

        return $this;
    }

    /**
     * Get defaultselectedline
     *
     * @return boolean
     */
    public function getDefaultselectedline()
    {
        return $this->defaultselectedline;
    }

    /**
     * Set idfktechattribs
     *
     * @param \Admin\Entity\RfqElementConfigTechattribs $idfktechattribs
     *
     * @return RfqElementConfigTechvattribs
     */
    public function setIdfktechattribs(\Admin\Entity\RfqElementConfigTechattribs $idfktechattribs = null)
    {
        $this->idfktechattribs = $idfktechattribs;

        return $this;
    }

    /**
     * Get idfktechattribs
     *
     * @return \Admin\Entity\RfqElementConfigTechattribs
     */
    public function getIdfktechattribs()
    {
        return $this->idfktechattribs;
    }
}
