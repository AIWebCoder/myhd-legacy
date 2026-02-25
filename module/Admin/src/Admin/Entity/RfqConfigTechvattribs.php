<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqConfigTechvattribs
 *
 * @ORM\Table(name="rfq_config_techvattribs", indexes={@ORM\Index(name="fk_rfq_config_techVattrib_rfg_config_techattrib1_idx", columns={"idFkTechAttrib"})})
 * @ORM\Entity
 */
class RfqConfigTechvattribs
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
     * @var string
     *
     * @ORM\Column(name="techVattribSelected", type="string", length=45, nullable=true)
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
     * @var \Admin\Entity\RfqConfigTechattribs
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqConfigTechattribs")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkTechAttrib", referencedColumnName="idTechAttrib")
     * })
     */
    private $idfktechattrib;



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
     * @return RfqConfigTechvattribs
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
     * @return RfqConfigTechvattribs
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
     * @return RfqConfigTechvattribs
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
     * @return RfqConfigTechvattribs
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
     * @return RfqConfigTechvattribs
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
     * @param string $techvattribselected
     *
     * @return RfqConfigTechvattribs
     */
    public function setTechvattribselected($techvattribselected)
    {
        $this->techvattribselected = $techvattribselected;

        return $this;
    }

    /**
     * Get techvattribselected
     *
     * @return string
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
     * @return RfqConfigTechvattribs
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
     * @return RfqConfigTechvattribs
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
     * @return RfqConfigTechvattribs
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
     * @return RfqConfigTechvattribs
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
     * Set idfktechattrib
     *
     * @param \Admin\Entity\RfqConfigTechattribs $idfktechattrib
     *
     * @return RfqConfigTechvattribs
     */
    public function setIdfktechattrib(\Admin\Entity\RfqConfigTechattribs $idfktechattrib = null)
    {
        $this->idfktechattrib = $idfktechattrib;

        return $this;
    }

    /**
     * Get idfktechattrib
     *
     * @return \Admin\Entity\RfqConfigTechattribs
     */
    public function getIdfktechattrib()
    {
        return $this->idfktechattrib;
    }
}
