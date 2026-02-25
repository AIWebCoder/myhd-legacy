<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PCharge
 *
 * @ORM\Table(name="p_charge", indexes={@ORM\Index(name="fk_p_charge_sp_poste1_idx", columns={"id_poste"})})
 * @ORM\Entity
 */
class PCharge
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var float
     *
     * @ORM\Column(name="temps_charge_planifie", type="float", precision=10, scale=0, nullable=true)
     */
    private $tempsChargePlanifie;

    /**
     * @var float
     *
     * @ORM\Column(name="temps_charge_reel", type="float", precision=10, scale=0, nullable=true)
     */
    private $tempsChargeReel;

    /**
     * @var float
     *
     * @ORM\Column(name="temps_disponibilite", type="float", precision=10, scale=0, nullable=true)
     */
    private $tempsDisponibilite;

    /**
     * @var float
     *
     * @ORM\Column(name="volume_impression", type="float", precision=10, scale=0, nullable=true)
     */
    private $volumeImpression;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_charge", type="date", nullable=true)
     */
    private $dateCharge;

    /**
     * @var float
     *
     * @ORM\Column(name="temps_non_disponibilite", type="float", precision=10, scale=0, nullable=true)
     */
    private $tempsNonDisponibilite;

    /**
     * @var string
     *
     * @ORM\Column(name="cause_non_disponibilite", type="string", length=245, nullable=true)
     */
    private $causeNonDisponibilite;

    /**
     * @var \Admin\Entity\SpPoste
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\SpPoste")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_poste", referencedColumnName="id")
     * })
     */
    private $idPoste;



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
     * Set tempsChargePlanifie
     *
     * @param float $tempsChargePlanifie
     *
     * @return PCharge
     */
    public function setTempsChargePlanifie($tempsChargePlanifie)
    {
        $this->tempsChargePlanifie = $tempsChargePlanifie;

        return $this;
    }

    /**
     * Get tempsChargePlanifie
     *
     * @return float
     */
    public function getTempsChargePlanifie()
    {
        return $this->tempsChargePlanifie;
    }

    /**
     * Set tempsChargeReel
     *
     * @param float $tempsChargeReel
     *
     * @return PCharge
     */
    public function setTempsChargeReel($tempsChargeReel)
    {
        $this->tempsChargeReel = $tempsChargeReel;

        return $this;
    }

    /**
     * Get tempsChargeReel
     *
     * @return float
     */
    public function getTempsChargeReel()
    {
        return $this->tempsChargeReel;
    }

    /**
     * Set tempsDisponibilite
     *
     * @param float $tempsDisponibilite
     *
     * @return PCharge
     */
    public function setTempsDisponibilite($tempsDisponibilite)
    {
        $this->tempsDisponibilite = $tempsDisponibilite;

        return $this;
    }

    /**
     * Get tempsDisponibilite
     *
     * @return float
     */
    public function getTempsDisponibilite()
    {
        return $this->tempsDisponibilite;
    }

    /**
     * Set volumeImpression
     *
     * @param float $volumeImpression
     *
     * @return PCharge
     */
    public function setVolumeImpression($volumeImpression)
    {
        $this->volumeImpression = $volumeImpression;

        return $this;
    }

    /**
     * Get volumeImpression
     *
     * @return float
     */
    public function getVolumeImpression()
    {
        return $this->volumeImpression;
    }

    /**
     * Set dateCharge
     *
     * @param \DateTime $dateCharge
     *
     * @return PCharge
     */
    public function setDateCharge($dateCharge)
    {
        $this->dateCharge = $dateCharge;

        return $this;
    }

    /**
     * Get dateCharge
     *
     * @return \DateTime
     */
    public function getDateCharge()
    {
        return $this->dateCharge;
    }

    /**
     * Set tempsNonDisponibilite
     *
     * @param float $tempsNonDisponibilite
     *
     * @return PCharge
     */
    public function setTempsNonDisponibilite($tempsNonDisponibilite)
    {
        $this->tempsNonDisponibilite = $tempsNonDisponibilite;

        return $this;
    }

    /**
     * Get tempsNonDisponibilite
     *
     * @return float
     */
    public function getTempsNonDisponibilite()
    {
        return $this->tempsNonDisponibilite;
    }

    /**
     * Set causeNonDisponibilite
     *
     * @param string $causeNonDisponibilite
     *
     * @return PCharge
     */
    public function setCauseNonDisponibilite($causeNonDisponibilite)
    {
        $this->causeNonDisponibilite = $causeNonDisponibilite;

        return $this;
    }

    /**
     * Get causeNonDisponibilite
     *
     * @return string
     */
    public function getCauseNonDisponibilite()
    {
        return $this->causeNonDisponibilite;
    }

    /**
     * Set idPoste
     *
     * @param \Admin\Entity\SpPoste $idPoste
     *
     * @return PCharge
     */
    public function setIdPoste(\Admin\Entity\SpPoste $idPoste = null)
    {
        $this->idPoste = $idPoste;

        return $this;
    }

    /**
     * Get idPoste
     *
     * @return \Admin\Entity\SpPoste
     */
    public function getIdPoste()
    {
        return $this->idPoste;
    }
}
