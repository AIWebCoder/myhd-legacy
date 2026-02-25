<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqPrint
 *
 * @ORM\Table(name="rfq_print")
 * @ORM\Entity
 */
class RfqPrint
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idprint", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idprint;

    /**
     * @var string
     *
     * @ORM\Column(name="printDesc", type="string", length=255, nullable=true)
     */
    private $printdesc;

    /**
     * @var string
     *
     * @ORM\Column(name="printLabel", type="string", length=255, nullable=true)
     */
    private $printlabel;

    /**
     * @var string
     *
     * @ORM\Column(name="inkPrintXml", type="text", length=65535, nullable=true)
     */
    private $inkprintxml;



    /**
     * Get idprint
     *
     * @return integer
     */
    public function getIdprint()
    {
        return $this->idprint;
    }

    /**
     * Set printdesc
     *
     * @param string $printdesc
     *
     * @return RfqPrint
     */
    public function setPrintdesc($printdesc)
    {
        $this->printdesc = $printdesc;

        return $this;
    }

    /**
     * Get printdesc
     *
     * @return string
     */
    public function getPrintdesc()
    {
        return $this->printdesc;
    }

    /**
     * Set printlabel
     *
     * @param string $printlabel
     *
     * @return RfqPrint
     */
    public function setPrintlabel($printlabel)
    {
        $this->printlabel = $printlabel;

        return $this;
    }

    /**
     * Get printlabel
     *
     * @return string
     */
    public function getPrintlabel()
    {
        return $this->printlabel;
    }

    /**
     * Set inkprintxml
     *
     * @param string $inkprintxml
     *
     * @return RfqPrint
     */
    public function setInkprintxml($inkprintxml)
    {
        $this->inkprintxml = $inkprintxml;

        return $this;
    }

    /**
     * Get inkprintxml
     *
     * @return string
     */
    public function getInkprintxml()
    {
        return $this->inkprintxml;
    }
}
