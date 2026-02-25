<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Jobstatusproduction
 *
 * @ORM\Table(name="jobstatusproduction", uniqueConstraints={@ORM\UniqueConstraint(name="id_UNIQUE", columns={"id"})})
 * @ORM\Entity
 */
class Jobstatusproduction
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
     * @ORM\Column(name="namestatus", type="string", length=45, nullable=true)
     */
    private $namestatus;

    /**
     * @var string
     *
     * @ORM\Column(name="code", type="string", length=45, nullable=true)
     */
    private $code;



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
     * Set namestatus
     *
     * @param string $namestatus
     *
     * @return Jobstatusproduction
     */
    public function setNamestatus($namestatus)
    {
        $this->namestatus = $namestatus;

        return $this;
    }

    /**
     * Get namestatus
     *
     * @return string
     */
    public function getNamestatus()
    {
        return $this->namestatus;
    }

    /**
     * Set code
     *
     * @param string $code
     *
     * @return Jobstatusproduction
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
}
