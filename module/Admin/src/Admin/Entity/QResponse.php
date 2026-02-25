<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * QResponse
 *
 * @ORM\Table(name="q_response", indexes={@ORM\Index(name="fk_response_question", columns={"idFkQuestion"}), @ORM\Index(name="fk_response_answer", columns={"idFkAnswer"}), @ORM\Index(name="fk_response_test", columns={"idFkTest"})})
 * @ORM\Entity
 */
class QResponse
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idResponse", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idresponse;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isTrue", type="boolean", nullable=false)
     */
    private $istrue;

    /**
     * @var \Admin\Entity\QAnswer
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\QAnswer")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkAnswer", referencedColumnName="idAnswer")
     * })
     */
    private $idfkanswer;

    /**
     * @var \Admin\Entity\QQuestion
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\QQuestion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkQuestion", referencedColumnName="idQuestion")
     * })
     */
    private $idfkquestion;

    /**
     * @var \Admin\Entity\QTest
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\QTest")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkTest", referencedColumnName="idTest")
     * })
     */
    private $idfktest;



    /**
     * Get idresponse
     *
     * @return integer
     */
    public function getIdresponse()
    {
        return $this->idresponse;
    }

    /**
     * Set istrue
     *
     * @param boolean $istrue
     *
     * @return QResponse
     */
    public function setIstrue($istrue)
    {
        $this->istrue = $istrue;

        return $this;
    }

    /**
     * Get istrue
     *
     * @return boolean
     */
    public function getIstrue()
    {
        return $this->istrue;
    }

    /**
     * Set idfkanswer
     *
     * @param \Admin\Entity\QAnswer $idfkanswer
     *
     * @return QResponse
     */
    public function setIdfkanswer(\Admin\Entity\QAnswer $idfkanswer = null)
    {
        $this->idfkanswer = $idfkanswer;

        return $this;
    }

    /**
     * Get idfkanswer
     *
     * @return \Admin\Entity\QAnswer
     */
    public function getIdfkanswer()
    {
        return $this->idfkanswer;
    }

    /**
     * Set idfkquestion
     *
     * @param \Admin\Entity\QQuestion $idfkquestion
     *
     * @return QResponse
     */
    public function setIdfkquestion(\Admin\Entity\QQuestion $idfkquestion = null)
    {
        $this->idfkquestion = $idfkquestion;

        return $this;
    }

    /**
     * Get idfkquestion
     *
     * @return \Admin\Entity\QQuestion
     */
    public function getIdfkquestion()
    {
        return $this->idfkquestion;
    }

    /**
     * Set idfktest
     *
     * @param \Admin\Entity\QTest $idfktest
     *
     * @return QResponse
     */
    public function setIdfktest(\Admin\Entity\QTest $idfktest = null)
    {
        $this->idfktest = $idfktest;

        return $this;
    }

    /**
     * Get idfktest
     *
     * @return \Admin\Entity\QTest
     */
    public function getIdfktest()
    {
        return $this->idfktest;
    }
}
