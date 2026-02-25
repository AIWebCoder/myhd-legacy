<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * QTest
 *
 * @ORM\Table(name="q_test")
 * @ORM\Entity
 */
class QTest
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idTest", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idtest;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="creationDate", type="datetime", nullable=false)
     */
    private $creationdate;

    /**
     * @var integer
     *
     * @ORM\Column(name="lastQuestion", type="integer", nullable=false)
     */
    private $lastquestion = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="nbQuestion", type="integer", nullable=true)
     */
    private $nbquestion;

    /**
     * @var string
     *
     * @ORM\Column(name="score", type="string", length=45, nullable=true)
     */
    private $score;

    /**
     * @var string
     *
     * @ORM\Column(name="result", type="string", length=45, nullable=true)
     */
    private $result;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkUser", type="bigint", nullable=false)
     */
    private $idfkuser;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkTheme", type="bigint", nullable=false)
     */
    private $idfktheme;



    /**
     * Get idtest
     *
     * @return integer
     */
    public function getIdtest()
    {
        return $this->idtest;
    }

    /**
     * Set creationdate
     *
     * @param \DateTime $creationdate
     *
     * @return QTest
     */
    public function setCreationdate($creationdate)
    {
        $this->creationdate = $creationdate;

        return $this;
    }

    /**
     * Get creationdate
     *
     * @return \DateTime
     */
    public function getCreationdate()
    {
        return $this->creationdate;
    }

    /**
     * Set lastquestion
     *
     * @param integer $lastquestion
     *
     * @return QTest
     */
    public function setLastquestion($lastquestion)
    {
        $this->lastquestion = $lastquestion;

        return $this;
    }

    /**
     * Get lastquestion
     *
     * @return integer
     */
    public function getLastquestion()
    {
        return $this->lastquestion;
    }

    /**
     * Set nbquestion
     *
     * @param integer $nbquestion
     *
     * @return QTest
     */
    public function setNbquestion($nbquestion)
    {
        $this->nbquestion = $nbquestion;

        return $this;
    }

    /**
     * Get nbquestion
     *
     * @return integer
     */
    public function getNbquestion()
    {
        return $this->nbquestion;
    }

    /**
     * Set score
     *
     * @param string $score
     *
     * @return QTest
     */
    public function setScore($score)
    {
        $this->score = $score;

        return $this;
    }

    /**
     * Get score
     *
     * @return string
     */
    public function getScore()
    {
        return $this->score;
    }

    /**
     * Set result
     *
     * @param string $result
     *
     * @return QTest
     */
    public function setResult($result)
    {
        $this->result = $result;

        return $this;
    }

    /**
     * Get result
     *
     * @return string
     */
    public function getResult()
    {
        return $this->result;
    }

    /**
     * Set idfkuser
     *
     * @param integer $idfkuser
     *
     * @return QTest
     */
    public function setIdfkuser($idfkuser)
    {
        $this->idfkuser = $idfkuser;

        return $this;
    }

    /**
     * Get idfkuser
     *
     * @return integer
     */
    public function getIdfkuser()
    {
        return $this->idfkuser;
    }

    /**
     * Set idfktheme
     *
     * @param integer $idfktheme
     *
     * @return QTest
     */
    public function setIdfktheme($idfktheme)
    {
        $this->idfktheme = $idfktheme;

        return $this;
    }

    /**
     * Get idfktheme
     *
     * @return integer
     */
    public function getIdfktheme()
    {
        return $this->idfktheme;
    }
}
