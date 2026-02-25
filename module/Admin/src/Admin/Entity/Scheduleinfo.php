<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Scheduleinfo
 *
 * @ORM\Table(name="scheduleinfo", indexes={@ORM\Index(name="job_idJob", columns={"job_idJob"})})
 * @ORM\Entity
 */
class Scheduleinfo
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idScheduleInfo", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idscheduleinfo;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateScheduleInfo", type="date", nullable=true)
     */
    private $datescheduleinfo;

    /**
     * @var string
     *
     * @ORM\Column(name="poste", type="string", length=255, nullable=true)
     */
    private $poste;

    /**
     * @var string
     *
     * @ORM\Column(name="label", type="string", length=255, nullable=true)
     */
    private $label;

    /**
     * @var string
     *
     * @ORM\Column(name="duration", type="string", length=45, nullable=true)
     */
    private $duration;

    /**
     * @var \Admin\Entity\Job
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Job")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="job_idJob", referencedColumnName="idJob")
     * })
     */
    private $jobjob;



    /**
     * Get idscheduleinfo
     *
     * @return integer
     */
    public function getIdscheduleinfo()
    {
        return $this->idscheduleinfo;
    }

    /**
     * Set datescheduleinfo
     *
     * @param \DateTime $datescheduleinfo
     *
     * @return Scheduleinfo
     */
    public function setDatescheduleinfo($datescheduleinfo)
    {
        $this->datescheduleinfo = $datescheduleinfo;

        return $this;
    }

    /**
     * Get datescheduleinfo
     *
     * @return \DateTime
     */
    public function getDatescheduleinfo()
    {
        return $this->datescheduleinfo;
    }

    /**
     * Set poste
     *
     * @param string $poste
     *
     * @return Scheduleinfo
     */
    public function setPoste($poste)
    {
        $this->poste = $poste;

        return $this;
    }

    /**
     * Get poste
     *
     * @return string
     */
    public function getPoste()
    {
        return $this->poste;
    }

    /**
     * Set label
     *
     * @param string $label
     *
     * @return Scheduleinfo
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
     * Set duration
     *
     * @param string $duration
     *
     * @return Scheduleinfo
     */
    public function setDuration($duration)
    {
        $this->duration = $duration;

        return $this;
    }

    /**
     * Get duration
     *
     * @return string
     */
    public function getDuration()
    {
        return $this->duration;
    }

    /**
     * Set jobjob
     *
     * @param \Admin\Entity\Job $jobjob
     *
     * @return Scheduleinfo
     */
    public function setJobjob(\Admin\Entity\Job $jobjob = null)
    {
        $this->jobjob = $jobjob;

        return $this;
    }

    /**
     * Get jobjob
     *
     * @return \Admin\Entity\Job
     */
    public function getJobjob()
    {
        return $this->jobjob;
    }
}
