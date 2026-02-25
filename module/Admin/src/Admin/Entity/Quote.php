<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Quote
 *
 * @ORM\Table(name="quote")
 * @ORM\Entity
 */
class Quote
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
     * @var string
     *
     * @ORM\Column(name="RFQNumber", type="string", length=45, nullable=true)
     */
    private $rfqnumber;

    /**
     * @var string
     *
     * @ORM\Column(name="VarNumber", type="string", length=45, nullable=true)
     */
    private $varnumber;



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
     * Set rfqnumber
     *
     * @param string $rfqnumber
     *
     * @return Quote
     */
    public function setRfqnumber($rfqnumber)
    {
        $this->rfqnumber = $rfqnumber;

        return $this;
    }

    /**
     * Get rfqnumber
     *
     * @return string
     */
    public function getRfqnumber()
    {
        return $this->rfqnumber;
    }

    /**
     * Set varnumber
     *
     * @param string $varnumber
     *
     * @return Quote
     */
    public function setVarnumber($varnumber)
    {
        $this->varnumber = $varnumber;

        return $this;
    }

    /**
     * Get varnumber
     *
     * @return string
     */
    public function getVarnumber()
    {
        return $this->varnumber;
    }
}
