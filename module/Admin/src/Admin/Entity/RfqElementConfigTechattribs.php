<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqElementConfigTechattribs
 *
 * @ORM\Table(name="rfq_element_config_techattribs", indexes={@ORM\Index(name="fk_rfg_element_config_techattribs_rfq_element_config_techda_idx", columns={"idFkElementConfigTechdatas"})})
 * @ORM\Entity
 */
class RfqElementConfigTechattribs
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idTechAttrib", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idtechattrib;

    /**
     * @var string
     *
     * @ORM\Column(name="techAttribSeq", type="string", length=45, nullable=true)
     */
    private $techattribseq;

    /**
     * @var string
     *
     * @ORM\Column(name="techAttribCode", type="string", length=45, nullable=true)
     */
    private $techattribcode;

    /**
     * @var string
     *
     * @ORM\Column(name="techAttribDesc", type="string", length=45, nullable=true)
     */
    private $techattribdesc;

    /**
     * @var string
     *
     * @ORM\Column(name="techAttribType", type="string", length=45, nullable=true)
     */
    private $techattribtype;

    /**
     * @var string
     *
     * @ORM\Column(name="techAttribLabel", type="string", length=255, nullable=true)
     */
    private $techattriblabel;

    /**
     * @var boolean
     *
     * @ORM\Column(name="techAttribSelected", type="boolean", nullable=true)
     */
    private $techattribselected;

    /**
     * @var string
     *
     * @ORM\Column(name="techAttribText", type="text", length=65535, nullable=true)
     */
    private $techattribtext;

    /**
     * @var string
     *
     * @ORM\Column(name="techAttribNote", type="text", length=65535, nullable=true)
     */
    private $techattribnote;

    /**
     * @var \Admin\Entity\RfqElementConfigTechdatas
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqElementConfigTechdatas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkElementConfigTechdatas", referencedColumnName="idrfq_config_techdata")
     * })
     */
    private $idfkelementconfigtechdatas;



    /**
     * Get idtechattrib
     *
     * @return integer
     */
    public function getIdtechattrib()
    {
        return $this->idtechattrib;
    }

    /**
     * Set techattribseq
     *
     * @param string $techattribseq
     *
     * @return RfqElementConfigTechattribs
     */
    public function setTechattribseq($techattribseq)
    {
        $this->techattribseq = $techattribseq;

        return $this;
    }

    /**
     * Get techattribseq
     *
     * @return string
     */
    public function getTechattribseq()
    {
        return $this->techattribseq;
    }

    /**
     * Set techattribcode
     *
     * @param string $techattribcode
     *
     * @return RfqElementConfigTechattribs
     */
    public function setTechattribcode($techattribcode)
    {
        $this->techattribcode = $techattribcode;

        return $this;
    }

    /**
     * Get techattribcode
     *
     * @return string
     */
    public function getTechattribcode()
    {
        return $this->techattribcode;
    }

    /**
     * Set techattribdesc
     *
     * @param string $techattribdesc
     *
     * @return RfqElementConfigTechattribs
     */
    public function setTechattribdesc($techattribdesc)
    {
        $this->techattribdesc = $techattribdesc;

        return $this;
    }

    /**
     * Get techattribdesc
     *
     * @return string
     */
    public function getTechattribdesc()
    {
        return $this->techattribdesc;
    }

    /**
     * Set techattribtype
     *
     * @param string $techattribtype
     *
     * @return RfqElementConfigTechattribs
     */
    public function setTechattribtype($techattribtype)
    {
        $this->techattribtype = $techattribtype;

        return $this;
    }

    /**
     * Get techattribtype
     *
     * @return string
     */
    public function getTechattribtype()
    {
        return $this->techattribtype;
    }

    /**
     * Set techattriblabel
     *
     * @param string $techattriblabel
     *
     * @return RfqElementConfigTechattribs
     */
    public function setTechattriblabel($techattriblabel)
    {
        $this->techattriblabel = $techattriblabel;

        return $this;
    }

    /**
     * Get techattriblabel
     *
     * @return string
     */
    public function getTechattriblabel()
    {
        return $this->techattriblabel;
    }

    /**
     * Set techattribselected
     *
     * @param boolean $techattribselected
     *
     * @return RfqElementConfigTechattribs
     */
    public function setTechattribselected($techattribselected)
    {
        $this->techattribselected = $techattribselected;

        return $this;
    }

    /**
     * Get techattribselected
     *
     * @return boolean
     */
    public function getTechattribselected()
    {
        return $this->techattribselected;
    }

    /**
     * Set techattribtext
     *
     * @param string $techattribtext
     *
     * @return RfqElementConfigTechattribs
     */
    public function setTechattribtext($techattribtext)
    {
        $this->techattribtext = $techattribtext;

        return $this;
    }

    /**
     * Get techattribtext
     *
     * @return string
     */
    public function getTechattribtext()
    {
        return $this->techattribtext;
    }

    /**
     * Set techattribnote
     *
     * @param string $techattribnote
     *
     * @return RfqElementConfigTechattribs
     */
    public function setTechattribnote($techattribnote)
    {
        $this->techattribnote = $techattribnote;

        return $this;
    }

    /**
     * Get techattribnote
     *
     * @return string
     */
    public function getTechattribnote()
    {
        return $this->techattribnote;
    }

    /**
     * Set idfkelementconfigtechdatas
     *
     * @param \Admin\Entity\RfqElementConfigTechdatas $idfkelementconfigtechdatas
     *
     * @return RfqElementConfigTechattribs
     */
    public function setIdfkelementconfigtechdatas(\Admin\Entity\RfqElementConfigTechdatas $idfkelementconfigtechdatas = null)
    {
        $this->idfkelementconfigtechdatas = $idfkelementconfigtechdatas;

        return $this;
    }

    /**
     * Get idfkelementconfigtechdatas
     *
     * @return \Admin\Entity\RfqElementConfigTechdatas
     */
    public function getIdfkelementconfigtechdatas()
    {
        return $this->idfkelementconfigtechdatas;
    }
}
