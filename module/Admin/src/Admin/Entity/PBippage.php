<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PBippage
 *
 * @ORM\Table(name="p_bippage", indexes={@ORM\Index(name="fk_p_bippage_p_tache1_idx", columns={"id_tache"})})
 * @ORM\Entity
 */
class PBippage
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
     * @ORM\Column(name="job_number", type="string", length=45, nullable=true)
     */
    private $jobNumber;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_bip", type="datetime", nullable=true)
     */
    private $dateBip;

    /**
     * @var string
     *
     * @ORM\Column(name="code_bip", type="string", length=245, nullable=true)
     */
    private $codeBip;

    /**
     * @var string
     *
     * @ORM\Column(name="info_bip", type="string", length=245, nullable=true)
     */
    private $infoBip;

    /**
     * @var string
     *
     * @ORM\Column(name="etat", type="string", length=45, nullable=true)
     */
    private $etat;

    /**
     * @var string
     *
     * @ORM\Column(name="transport", type="string", length=255, nullable=true)
     */
    private $transport;

    /**
     * @var integer
     *
     * @ORM\Column(name="id_user", type="bigint", nullable=true)
     */
    private $idUser;

    /**
     * @var \Admin\Entity\PTache
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PTache")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tache", referencedColumnName="id")
     * })
     */
    private $idTache;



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
     * Set jobNumber
     *
     * @param string $jobNumber
     *
     * @return PBippage
     */
    public function setJobNumber($jobNumber)
    {
        $this->jobNumber = $jobNumber;

        return $this;
    }

    /**
     * Get jobNumber
     *
     * @return string
     */
    public function getJobNumber()
    {
        return $this->jobNumber;
    }

    /**
     * Set dateBip
     *
     * @param \DateTime $dateBip
     *
     * @return PBippage
     */
    public function setDateBip($dateBip)
    {
        $this->dateBip = $dateBip;

        return $this;
    }

    /**
     * Get dateBip
     *
     * @return \DateTime
     */
    public function getDateBip()
    {
        return $this->dateBip;
    }

    /**
     * Set codeBip
     *
     * @param string $codeBip
     *
     * @return PBippage
     */
    public function setCodeBip($codeBip)
    {
        $this->codeBip = $codeBip;

        return $this;
    }

    /**
     * Get codeBip
     *
     * @return string
     */
    public function getCodeBip()
    {
        return $this->codeBip;
    }

    /**
     * Set infoBip
     *
     * @param string $infoBip
     *
     * @return PBippage
     */
    public function setInfoBip($infoBip)
    {
        $this->infoBip = $infoBip;

        return $this;
    }

    /**
     * Get infoBip
     *
     * @return string
     */
    public function getInfoBip()
    {
        return $this->infoBip;
    }

    /**
     * Set etat
     *
     * @param string $etat
     *
     * @return PBippage
     */
    public function setEtat($etat)
    {
        $this->etat = $etat;

        return $this;
    }

    /**
     * Get etat
     *
     * @return string
     */
    public function getEtat()
    {
        return $this->etat;
    }

    /**
     * Set transport
     *
     * @param string $transport
     *
     * @return PBippage
     */
    public function setTransport($transport)
    {
        $this->transport = $transport;

        return $this;
    }

    /**
     * Get transport
     *
     * @return string
     */
    public function getTransport()
    {
        return $this->transport;
    }

    /**
     * Set idUser
     *
     * @param integer $idUser
     *
     * @return PBippage
     */
    public function setIdUser($idUser)
    {
        $this->idUser = $idUser;

        return $this;
    }

    /**
     * Get idUser
     *
     * @return integer
     */
    public function getIdUser()
    {
        return $this->idUser;
    }

    /**
     * Set idTache
     *
     * @param \Admin\Entity\PTache $idTache
     *
     * @return PBippage
     */
    public function setIdTache(\Admin\Entity\PTache $idTache = null)
    {
        $this->idTache = $idTache;

        return $this;
    }

    /**
     * Get idTache
     *
     * @return \Admin\Entity\PTache
     */
    public function getIdTache()
    {
        return $this->idTache;
    }
}
