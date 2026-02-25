<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdLineTg
 *
 * @ORM\Table(name="hd_line_tg", indexes={@ORM\Index(name="idFkTg", columns={"idFkTg"})})
 * @ORM\Entity
 */
class HdLineTg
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
     * @var string
     *
     * @ORM\Column(name="code", type="string", length=45, nullable=false)
     */
    private $code;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isDefaultValue", type="boolean", nullable=false)
     */
    private $isdefaultvalue = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isRequiredValue", type="boolean", nullable=true)
     */
    private $isrequiredvalue = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkElement", type="bigint", nullable=true)
     */
    private $idfkelement;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkProduct", type="bigint", nullable=true)
     */
    private $idfkproduct;

    /**
     * @var integer
     *
     * @ORM\Column(name="ordreShow", type="integer", nullable=false)
     */
    private $ordreshow = '0';

    /**
     * @var \Admin\Entity\HdTechnicalGroups
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdTechnicalGroups")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkTg", referencedColumnName="id")
     * })
     */
    private $idfktg;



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
     * Set code
     *
     * @param string $code
     *
     * @return HdLineTg
     */
    public function setCode($code)
    {
        $this->code = $code;

        return $this;
    }

    /**
     * Get code
     *
     * @return string
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * Set isdefaultvalue
     *
     * @param boolean $isdefaultvalue
     *
     * @return HdLineTg
     */
    public function setIsdefaultvalue($isdefaultvalue)
    {
        $this->isdefaultvalue = $isdefaultvalue;

        return $this;
    }

    /**
     * Get isdefaultvalue
     *
     * @return boolean
     */
    public function getIsdefaultvalue()
    {
        return $this->isdefaultvalue;
    }

    /**
     * Set isrequiredvalue
     *
     * @param boolean $isrequiredvalue
     *
     * @return HdLineTg
     */
    public function setIsrequiredvalue($isrequiredvalue)
    {
        $this->isrequiredvalue = $isrequiredvalue;

        return $this;
    }

    /**
     * Get isrequiredvalue
     *
     * @return boolean
     */
    public function getIsrequiredvalue()
    {
        return $this->isrequiredvalue;
    }

    /**
     * Set idfkelement
     *
     * @param integer $idfkelement
     *
     * @return HdLineTg
     */
    public function setIdfkelement($idfkelement)
    {
        $this->idfkelement = $idfkelement;

        return $this;
    }

    /**
     * Get idfkelement
     *
     * @return integer
     */
    public function getIdfkelement()
    {
        return $this->idfkelement;
    }

    /**
     * Set idfkproduct
     *
     * @param integer $idfkproduct
     *
     * @return HdLineTg
     */
    public function setIdfkproduct($idfkproduct)
    {
        $this->idfkproduct = $idfkproduct;

        return $this;
    }

    /**
     * Get idfkproduct
     *
     * @return integer
     */
    public function getIdfkproduct()
    {
        return $this->idfkproduct;
    }

    /**
     * Set ordreshow
     *
     * @param integer $ordreshow
     *
     * @return HdLineTg
     */
    public function setOrdreshow($ordreshow)
    {
        $this->ordreshow = $ordreshow;

        return $this;
    }

    /**
     * Get ordreshow
     *
     * @return integer
     */
    public function getOrdreshow()
    {
        return $this->ordreshow;
    }

    /**
     * Set idfktg
     *
     * @param \Admin\Entity\HdTechnicalGroups $idfktg
     *
     * @return HdLineTg
     */
    public function setIdfktg(\Admin\Entity\HdTechnicalGroups $idfktg = null)
    {
        $this->idfktg = $idfktg;

        return $this;
    }

    /**
     * Get idfktg
     *
     * @return \Admin\Entity\HdTechnicalGroups
     */
    public function getIdfktg()
    {
        return $this->idfktg;
    }
}
