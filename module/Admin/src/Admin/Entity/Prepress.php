<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Prepress
 *
 * @ORM\Table(name="prepress")
 * @ORM\Entity
 */
class Prepress
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idPrepress", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idprepress;

    /**
     * @var string
     *
     * @ORM\Column(name="prepressInformations", type="text", length=65535, nullable=false)
     */
    private $prepressinformations;

    /**
     * @var string
     *
     * @ORM\Column(name="prepressNotes", type="text", length=65535, nullable=false)
     */
    private $prepressnotes;



    /**
     * Get idprepress
     *
     * @return integer
     */
    public function getIdprepress()
    {
        return $this->idprepress;
    }

    /**
     * Set prepressinformations
     *
     * @param string $prepressinformations
     *
     * @return Prepress
     */
    public function setPrepressinformations($prepressinformations)
    {
        $this->prepressinformations = $prepressinformations;

        return $this;
    }

    /**
     * Get prepressinformations
     *
     * @return string
     */
    public function getPrepressinformations()
    {
        return $this->prepressinformations;
    }

    /**
     * Set prepressnotes
     *
     * @param string $prepressnotes
     *
     * @return Prepress
     */
    public function setPrepressnotes($prepressnotes)
    {
        $this->prepressnotes = $prepressnotes;

        return $this;
    }

    /**
     * Get prepressnotes
     *
     * @return string
     */
    public function getPrepressnotes()
    {
        return $this->prepressnotes;
    }
}
