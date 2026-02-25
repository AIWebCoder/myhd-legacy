<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqFormat
 *
 * @ORM\Table(name="rfq_format")
 * @ORM\Entity
 */
class RfqFormat
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idformat", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idformat;

    /**
     * @var string
     *
     * @ORM\Column(name="labelFormat", type="string", length=255, nullable=true)
     */
    private $labelformat;

    /**
     * @var string
     *
     * @ORM\Column(name="descFormat", type="string", length=45, nullable=false)
     */
    private $descformat;

    /**
     * @var string
     *
     * @ORM\Column(name="widthFormat", type="string", length=45, nullable=false)
     */
    private $widthformat;

    /**
     * @var string
     *
     * @ORM\Column(name="heightFormat", type="string", length=45, nullable=false)
     */
    private $heightformat;



    /**
     * Get idformat
     *
     * @return integer
     */
    public function getIdformat()
    {
        return $this->idformat;
    }

    /**
     * Set labelformat
     *
     * @param string $labelformat
     *
     * @return RfqFormat
     */
    public function setLabelformat($labelformat)
    {
        $this->labelformat = $labelformat;

        return $this;
    }

    /**
     * Get labelformat
     *
     * @return string
     */
    public function getLabelformat()
    {
        return $this->labelformat;
    }

    /**
     * Set descformat
     *
     * @param string $descformat
     *
     * @return RfqFormat
     */
    public function setDescformat($descformat)
    {
        $this->descformat = $descformat;

        return $this;
    }

    /**
     * Get descformat
     *
     * @return string
     */
    public function getDescformat()
    {
        return $this->descformat;
    }

    /**
     * Set widthformat
     *
     * @param string $widthformat
     *
     * @return RfqFormat
     */
    public function setWidthformat($widthformat)
    {
        $this->widthformat = $widthformat;

        return $this;
    }

    /**
     * Get widthformat
     *
     * @return string
     */
    public function getWidthformat()
    {
        return $this->widthformat;
    }

    /**
     * Set heightformat
     *
     * @param string $heightformat
     *
     * @return RfqFormat
     */
    public function setHeightformat($heightformat)
    {
        $this->heightformat = $heightformat;

        return $this;
    }

    /**
     * Get heightformat
     *
     * @return string
     */
    public function getHeightformat()
    {
        return $this->heightformat;
    }
}
