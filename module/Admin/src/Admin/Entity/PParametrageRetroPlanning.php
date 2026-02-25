<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PParametrageRetroPlanning
 *
 * @ORM\Table(name="p_parametrage_retro_planning", indexes={@ORM\Index(name="idfkproduct", columns={"idfkproduct"})})
 * @ORM\Entity
 */
class PParametrageRetroPlanning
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
     * @var integer
     *
     * @ORM\Column(name="idPost", type="bigint", nullable=false)
     */
    private $idpost;

    /**
     * @var string
     *
     * @ORM\Column(name="label", type="string", length=255, nullable=true)
     */
    private $label;

    /**
     * @var integer
     *
     * @ORM\Column(name="delaiMin", type="integer", nullable=false)
     */
    private $delaimin = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="delaiMax", type="integer", nullable=false)
     */
    private $delaimax = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="duration", type="integer", nullable=false)
     */
    private $duration;

    /**
     * @var \Admin\Entity\PProductIntraprint
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PProductIntraprint")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfkproduct", referencedColumnName="id")
     * })
     */
    private $idfkproduct;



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
     * Set idpost
     *
     * @param integer $idpost
     *
     * @return PParametrageRetroPlanning
     */
    public function setIdpost($idpost)
    {
        $this->idpost = $idpost;

        return $this;
    }

    /**
     * Get idpost
     *
     * @return integer
     */
    public function getIdpost()
    {
        return $this->idpost;
    }

    /**
     * Set label
     *
     * @param string $label
     *
     * @return PParametrageRetroPlanning
     */
    public function setLabel($label)
    {
        $this->label = $label;

        return $this;
    }

    /**
     * Get label
     *
     * @return string
     */
    public function getLabel()
    {
        return $this->label;
    }

    /**
     * Set delaimin
     *
     * @param integer $delaimin
     *
     * @return PParametrageRetroPlanning
     */
    public function setDelaimin($delaimin)
    {
        $this->delaimin = $delaimin;

        return $this;
    }

    /**
     * Get delaimin
     *
     * @return integer
     */
    public function getDelaimin()
    {
        return $this->delaimin;
    }

    /**
     * Set delaimax
     *
     * @param integer $delaimax
     *
     * @return PParametrageRetroPlanning
     */
    public function setDelaimax($delaimax)
    {
        $this->delaimax = $delaimax;

        return $this;
    }

    /**
     * Get delaimax
     *
     * @return integer
     */
    public function getDelaimax()
    {
        return $this->delaimax;
    }

    /**
     * Set duration
     *
     * @param integer $duration
     *
     * @return PParametrageRetroPlanning
     */
    public function setDuration($duration)
    {
        $this->duration = $duration;

        return $this;
    }

    /**
     * Get duration
     *
     * @return integer
     */
    public function getDuration()
    {
        return $this->duration;
    }

    /**
     * Set idfkproduct
     *
     * @param \Admin\Entity\PProductIntraprint $idfkproduct
     *
     * @return PParametrageRetroPlanning
     */
    public function setIdfkproduct(\Admin\Entity\PProductIntraprint $idfkproduct = null)
    {
        $this->idfkproduct = $idfkproduct;

        return $this;
    }

    /**
     * Get idfkproduct
     *
     * @return \Admin\Entity\PProductIntraprint
     */
    public function getIdfkproduct()
    {
        return $this->idfkproduct;
    }
}
