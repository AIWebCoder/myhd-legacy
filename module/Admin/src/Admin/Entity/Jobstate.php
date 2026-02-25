<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Jobstate
 *
 * @ORM\Table(name="jobstate", uniqueConstraints={@ORM\UniqueConstraint(name="id_UNIQUE", columns={"id"})})
 * @ORM\Entity
 */
class Jobstate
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
     * @ORM\Column(name="namestate", type="string", length=45, nullable=true)
     */
    private $namestate;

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
     * Set namestate
     *
     * @param string $namestate
     *
     * @return Jobstate
     */
    public function setNamestate($namestate)
    {
        $this->namestate = $namestate;

        return $this;
    }

    /**
     * Get namestate
     *
     * @return string
     */
    public function getNamestate()
    {
        return $this->namestate;
    }

    /**
     * Set code
     *
     * @param string $code
     *
     * @return Jobstate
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
