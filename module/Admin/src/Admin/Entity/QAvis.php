<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * QAvis
 *
 * @ORM\Table(name="q_avis", indexes={@ORM\Index(name="idfkquestion", columns={"idfkquestion"})})
 * @ORM\Entity
 */
class QAvis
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
     * @ORM\Column(name="msgAvis", type="text", length=65535, nullable=false)
     */
    private $msgavis;

    /**
     * @var boolean
     *
     * @ORM\Column(name="acceptCondition", type="boolean", nullable=false)
     */
    private $acceptcondition = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="idfkquestion", type="integer", nullable=false)
     */
    private $idfkquestion;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfkTest", type="integer", nullable=false)
     */
    private $idfktest;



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
     * Set msgavis
     *
     * @param string $msgavis
     *
     * @return QAvis
     */
    public function setMsgavis($msgavis)
    {
        $this->msgavis = $msgavis;

        return $this;
    }

    /**
     * Get msgavis
     *
     * @return string
     */
    public function getMsgavis()
    {
        return $this->msgavis;
    }

    /**
     * Set acceptcondition
     *
     * @param boolean $acceptcondition
     *
     * @return QAvis
     */
    public function setAcceptcondition($acceptcondition)
    {
        $this->acceptcondition = $acceptcondition;

        return $this;
    }

    /**
     * Get acceptcondition
     *
     * @return boolean
     */
    public function getAcceptcondition()
    {
        return $this->acceptcondition;
    }

    /**
     * Set idfkquestion
     *
     * @param integer $idfkquestion
     *
     * @return QAvis
     */
    public function setIdfkquestion($idfkquestion)
    {
        $this->idfkquestion = $idfkquestion;

        return $this;
    }

    /**
     * Get idfkquestion
     *
     * @return integer
     */
    public function getIdfkquestion()
    {
        return $this->idfkquestion;
    }

    /**
     * Set idfktest
     *
     * @param integer $idfktest
     *
     * @return QAvis
     */
    public function setIdfktest($idfktest)
    {
        $this->idfktest = $idfktest;

        return $this;
    }

    /**
     * Get idfktest
     *
     * @return integer
     */
    public function getIdfktest()
    {
        return $this->idfktest;
    }
}
