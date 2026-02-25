<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Model
 *
 * @ORM\Table(name="model", indexes={@ORM\Index(name="idJobModel", columns={"idJobModel"})})
 * @ORM\Entity
 */
class Model
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idModel", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idmodel;

    /**
     * @var string
     *
     * @ORM\Column(name="nameModel", type="string", length=255, nullable=false)
     */
    private $namemodel;

    /**
     * @var \Admin\Entity\Job
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Job")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idJobModel", referencedColumnName="idJob")
     * })
     */
    private $idjobmodel;



    /**
     * Get idmodel
     *
     * @return integer
     */
    public function getIdmodel()
    {
        return $this->idmodel;
    }

    /**
     * Set namemodel
     *
     * @param string $namemodel
     *
     * @return Model
     */
    public function setNamemodel($namemodel)
    {
        $this->namemodel = $namemodel;

        return $this;
    }

    /**
     * Get namemodel
     *
     * @return string
     */
    public function getNamemodel()
    {
        return $this->namemodel;
    }

    /**
     * Set idjobmodel
     *
     * @param \Admin\Entity\Job $idjobmodel
     *
     * @return Model
     */
    public function setIdjobmodel(\Admin\Entity\Job $idjobmodel = null)
    {
        $this->idjobmodel = $idjobmodel;

        return $this;
    }

    /**
     * Get idjobmodel
     *
     * @return \Admin\Entity\Job
     */
    public function getIdjobmodel()
    {
        return $this->idjobmodel;
    }
}
