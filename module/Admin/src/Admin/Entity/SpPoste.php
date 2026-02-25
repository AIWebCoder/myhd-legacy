<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * SpPoste
 *
 * @ORM\Table(name="sp_poste")
 * @ORM\Entity
 */
class SpPoste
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
     * @var string
     *
     * @ORM\Column(name="libelle", type="string", length=255, nullable=true)
     */
    private $libelle;

    /**
     * @var integer
     *
     * @ORM\Column(name="capacite", type="integer", nullable=true)
     */
    private $capacite;

    /**
     * @var string
     *
     * @ORM\Column(name="machines", type="string", length=255, nullable=true)
     */
    private $machines;

    /**
     * @var string
     *
     * @ORM\Column(name="groupe", type="string", nullable=true)
     */
    private $groupe;

    /**
     * @var string
     *
     * @ORM\Column(name="groupe_retro_planning", type="string", length=255, nullable=true)
     */
    private $groupeRetroPlanning;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", nullable=true)
     */
    private $type;

    /**
     * @var integer
     *
     * @ORM\Column(name="retard", type="integer", nullable=false)
     */
    private $retard;

    /**
     * @var integer
     *
     * @ORM\Column(name="ordre", type="integer", nullable=true)
     */
    private $ordre;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_autorized_to_show_in_planning", type="boolean", nullable=false)
     */
    private $isAutorizedToShowInPlanning = '1';

    /**
     * @var string
     *
     * @ORM\Column(name="codeposte", type="string", length=254, nullable=false)
     */
    private $codeposte;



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
     * Set libelle
     *
     * @param string $libelle
     *
     * @return SpPoste
     */
    public function setLibelle($libelle)
    {
        $this->libelle = $libelle;

        return $this;
    }

    /**
     * Get libelle
     *
     * @return string
     */
    public function getLibelle()
    {
        return $this->libelle;
    }

    /**
     * Set capacite
     *
     * @param integer $capacite
     *
     * @return SpPoste
     */
    public function setCapacite($capacite)
    {
        $this->capacite = $capacite;

        return $this;
    }

    /**
     * Get capacite
     *
     * @return integer
     */
    public function getCapacite()
    {
        return $this->capacite;
    }

    /**
     * Set machines
     *
     * @param string $machines
     *
     * @return SpPoste
     */
    public function setMachines($machines)
    {
        $this->machines = $machines;

        return $this;
    }

    /**
     * Get machines
     *
     * @return string
     */
    public function getMachines()
    {
        return $this->machines;
    }

    /**
     * Set groupe
     *
     * @param string $groupe
     *
     * @return SpPoste
     */
    public function setGroupe($groupe)
    {
        $this->groupe = $groupe;

        return $this;
    }

    /**
     * Get groupe
     *
     * @return string
     */
    public function getGroupe()
    {
        return $this->groupe;
    }

    /**
     * Set groupeRetroPlanning
     *
     * @param string $groupeRetroPlanning
     *
     * @return SpPoste
     */
    public function setGroupeRetroPlanning($groupeRetroPlanning)
    {
        $this->groupeRetroPlanning = $groupeRetroPlanning;

        return $this;
    }

    /**
     * Get groupeRetroPlanning
     *
     * @return string
     */
    public function getGroupeRetroPlanning()
    {
        return $this->groupeRetroPlanning;
    }

    /**
     * Set type
     *
     * @param string $type
     *
     * @return SpPoste
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type
     *
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set retard
     *
     * @param integer $retard
     *
     * @return SpPoste
     */
    public function setRetard($retard)
    {
        $this->retard = $retard;

        return $this;
    }

    /**
     * Get retard
     *
     * @return integer
     */
    public function getRetard()
    {
        return $this->retard;
    }

    /**
     * Set ordre
     *
     * @param integer $ordre
     *
     * @return SpPoste
     */
    public function setOrdre($ordre)
    {
        $this->ordre = $ordre;

        return $this;
    }

    /**
     * Get ordre
     *
     * @return integer
     */
    public function getOrdre()
    {
        return $this->ordre;
    }

    /**
     * Set isAutorizedToShowInPlanning
     *
     * @param boolean $isAutorizedToShowInPlanning
     *
     * @return SpPoste
     */
    public function setIsAutorizedToShowInPlanning($isAutorizedToShowInPlanning)
    {
        $this->isAutorizedToShowInPlanning = $isAutorizedToShowInPlanning;

        return $this;
    }

    /**
     * Get isAutorizedToShowInPlanning
     *
     * @return boolean
     */
    public function getIsAutorizedToShowInPlanning()
    {
        return $this->isAutorizedToShowInPlanning;
    }

    /**
     * Set codeposte
     *
     * @param string $codeposte
     *
     * @return SpPoste
     */
    public function setCodeposte($codeposte)
    {
        $this->codeposte = $codeposte;

        return $this;
    }

    /**
     * Get codeposte
     *
     * @return string
     */
    public function getCodeposte()
    {
        return $this->codeposte;
    }
}
