<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdTacheReport
 *
 * @ORM\Table(name="hd_tache_report", indexes={@ORM\Index(name="id_tache", columns={"id_tache"})})
 * @ORM\Entity
 */
class HdTacheReport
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
     * @ORM\Column(name="motif", type="string", length=255, nullable=false)
     */
    private $motif;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_report", type="datetime", nullable=false)
     */
    private $dateReport;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_tache", type="datetime", nullable=false)
     */
    private $dateTache;

    /**
     * @var \Admin\Entity\HdTache
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdTache")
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
     * Set motif
     *
     * @param string $motif
     *
     * @return HdTacheReport
     */
    public function setMotif($motif)
    {
        $this->motif = $motif;

        return $this;
    }

    /**
     * Get motif
     *
     * @return string
     */
    public function getMotif()
    {
        return $this->motif;
    }

    /**
     * Set dateReport
     *
     * @param \DateTime $dateReport
     *
     * @return HdTacheReport
     */
    public function setDateReport($dateReport)
    {
        $this->dateReport = $dateReport;

        return $this;
    }

    /**
     * Get dateReport
     *
     * @return \DateTime
     */
    public function getDateReport()
    {
        return $this->dateReport;
    }

    /**
     * Set dateTache
     *
     * @param \DateTime $dateTache
     *
     * @return HdTacheReport
     */
    public function setDateTache($dateTache)
    {
        $this->dateTache = $dateTache;

        return $this;
    }

    /**
     * Get dateTache
     *
     * @return \DateTime
     */
    public function getDateTache()
    {
        return $this->dateTache;
    }

    /**
     * Set idTache
     *
     * @param \Admin\Entity\HdTache $idTache
     *
     * @return HdTacheReport
     */
    public function setIdTache(\Admin\Entity\HdTache $idTache = null)
    {
        $this->idTache = $idTache;

        return $this;
    }

    /**
     * Get idTache
     *
     * @return \Admin\Entity\HdTache
     */
    public function getIdTache()
    {
        return $this->idTache;
    }
}
