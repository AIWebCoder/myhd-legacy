<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RDeadlineType
 *
 * @ORM\Table(name="r_deadline_type")
 * @ORM\Entity
 */
class RDeadlineType
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id_deadline_type", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idDeadlineType;

    /**
     * @var string
     *
     * @ORM\Column(name="code", type="string", length=45, nullable=true)
     */
    private $code;

    /**
     * @var integer
     *
     * @ORM\Column(name="nbjours", type="integer", nullable=true)
     */
    private $nbjours;



    /**
     * Get idDeadlineType
     *
     * @return integer
     */
    public function getIdDeadlineType()
    {
        return $this->idDeadlineType;
    }

    /**
     * Set code
     *
     * @param string $code
     *
     * @return RDeadlineType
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
     * Set nbjours
     *
     * @param integer $nbjours
     *
     * @return RDeadlineType
     */
    public function setNbjours($nbjours)
    {
        $this->nbjours = $nbjours;

        return $this;
    }

    /**
     * Get nbjours
     *
     * @return integer
     */
    public function getNbjours()
    {
        return $this->nbjours;
    }
}
