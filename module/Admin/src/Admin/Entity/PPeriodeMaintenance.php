<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PPeriodeMaintenance
 *
 * @ORM\Table(name="p_periode_maintenance", indexes={@ORM\Index(name="fkauserpost", columns={"idfkaffectationuserpost"})})
 * @ORM\Entity
 */
class PPeriodeMaintenance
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
     * @var \DateTime
     *
     * @ORM\Column(name="date_debut_maintenance", type="datetime", nullable=true)
     */
    private $dateDebutMaintenance;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_fin_maintenance", type="datetime", nullable=true)
     */
    private $dateFinMaintenance;

    /**
     * @var \Admin\Entity\PAffectationUserPoste
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PAffectationUserPoste")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfkaffectationuserpost", referencedColumnName="id")
     * })
     */
    private $idfkaffectationuserpost;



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
     * Set dateDebutMaintenance
     *
     * @param \DateTime $dateDebutMaintenance
     *
     * @return PPeriodeMaintenance
     */
    public function setDateDebutMaintenance($dateDebutMaintenance)
    {
        $this->dateDebutMaintenance = $dateDebutMaintenance;

        return $this;
    }

    /**
     * Get dateDebutMaintenance
     *
     * @return \DateTime
     */
    public function getDateDebutMaintenance()
    {
        return $this->dateDebutMaintenance;
    }

    /**
     * Set dateFinMaintenance
     *
     * @param \DateTime $dateFinMaintenance
     *
     * @return PPeriodeMaintenance
     */
    public function setDateFinMaintenance($dateFinMaintenance)
    {
        $this->dateFinMaintenance = $dateFinMaintenance;

        return $this;
    }

    /**
     * Get dateFinMaintenance
     *
     * @return \DateTime
     */
    public function getDateFinMaintenance()
    {
        return $this->dateFinMaintenance;
    }

    /**
     * Set idfkaffectationuserpost
     *
     * @param \Admin\Entity\PAffectationUserPoste $idfkaffectationuserpost
     *
     * @return PPeriodeMaintenance
     */
    public function setIdfkaffectationuserpost(\Admin\Entity\PAffectationUserPoste $idfkaffectationuserpost = null)
    {
        $this->idfkaffectationuserpost = $idfkaffectationuserpost;

        return $this;
    }

    /**
     * Get idfkaffectationuserpost
     *
     * @return \Admin\Entity\PAffectationUserPoste
     */
    public function getIdfkaffectationuserpost()
    {
        return $this->idfkaffectationuserpost;
    }
}
