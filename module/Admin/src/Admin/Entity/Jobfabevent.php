<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Jobfabevent
 *
 * @ORM\Table(name="jobfabevent", uniqueConstraints={@ORM\UniqueConstraint(name="idJobFabEvent", columns={"idJobFabEvent"})}, indexes={@ORM\Index(name="idJobFab", columns={"idJobFab"}), @ORM\Index(name="idUserFab", columns={"idUserFab"})})
 * @ORM\Entity
 */
class Jobfabevent
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idJobFabEvent", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idjobfabevent;

    /**
     * @var string
     *
     * @ORM\Column(name="labelJobFabEvent", type="string", length=255, nullable=false)
     */
    private $labeljobfabevent;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateJobFabEvent", type="datetime", nullable=false)
     */
    private $datejobfabevent;

    /**
     * @var \Admin\Entity\Job
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Job")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idJobFab", referencedColumnName="idJob")
     * })
     */
    private $idjobfab;

    /**
     * @var \Admin\Entity\User
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\User")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idUserFab", referencedColumnName="idUser")
     * })
     */
    private $iduserfab;



    /**
     * Get idjobfabevent
     *
     * @return integer
     */
    public function getIdjobfabevent()
    {
        return $this->idjobfabevent;
    }

    /**
     * Set labeljobfabevent
     *
     * @param string $labeljobfabevent
     *
     * @return Jobfabevent
     */
    public function setLabeljobfabevent($labeljobfabevent)
    {
        $this->labeljobfabevent = $labeljobfabevent;

        return $this;
    }

    /**
     * Get labeljobfabevent
     *
     * @return string
     */
    public function getLabeljobfabevent()
    {
        return $this->labeljobfabevent;
    }

    /**
     * Set datejobfabevent
     *
     * @param \DateTime $datejobfabevent
     *
     * @return Jobfabevent
     */
    public function setDatejobfabevent($datejobfabevent)
    {
        $this->datejobfabevent = $datejobfabevent;

        return $this;
    }

    /**
     * Get datejobfabevent
     *
     * @return \DateTime
     */
    public function getDatejobfabevent()
    {
        return $this->datejobfabevent;
    }

    /**
     * Set idjobfab
     *
     * @param \Admin\Entity\Job $idjobfab
     *
     * @return Jobfabevent
     */
    public function setIdjobfab(\Admin\Entity\Job $idjobfab = null)
    {
        $this->idjobfab = $idjobfab;

        return $this;
    }

    /**
     * Get idjobfab
     *
     * @return \Admin\Entity\Job
     */
    public function getIdjobfab()
    {
        return $this->idjobfab;
    }

    /**
     * Set iduserfab
     *
     * @param \Admin\Entity\User $iduserfab
     *
     * @return Jobfabevent
     */
    public function setIduserfab(\Admin\Entity\User $iduserfab = null)
    {
        $this->iduserfab = $iduserfab;

        return $this;
    }

    /**
     * Get iduserfab
     *
     * @return \Admin\Entity\User
     */
    public function getIduserfab()
    {
        return $this->iduserfab;
    }
}
