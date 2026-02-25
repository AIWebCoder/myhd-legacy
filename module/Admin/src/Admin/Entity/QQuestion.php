<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * QQuestion
 *
 * @ORM\Table(name="q_question", indexes={@ORM\Index(name="fk_question_theme", columns={"idFkTheme"}), @ORM\Index(name="parentQuestion", columns={"parentQuestion"})})
 * @ORM\Entity
 */
class QQuestion
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idQuestion", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idquestion;

    /**
     * @var string
     *
     * @ORM\Column(name="content", type="string", length=255, nullable=false)
     */
    private $content;

    /**
     * @var integer
     *
     * @ORM\Column(name="ordre", type="integer", nullable=true)
     */
    private $ordre;

    /**
     * @var string
     *
     * @ORM\Column(name="txtHeaderQuestion", type="text", length=65535, nullable=true)
     */
    private $txtheaderquestion;

    /**
     * @var string
     *
     * @ORM\Column(name="classImgHeaderQuestion", type="text", length=65535, nullable=true)
     */
    private $classimgheaderquestion;

    /**
     * @var string
     *
     * @ORM\Column(name="classColorHeaderQuestion", type="text", length=65535, nullable=true)
     */
    private $classcolorheaderquestion;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isShowHelp", type="boolean", nullable=false)
     */
    private $isshowhelp = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isShowInResult", type="boolean", nullable=false)
     */
    private $isshowinresult = '1';

    /**
     * @var boolean
     *
     * @ORM\Column(name="requireFields", type="boolean", nullable=false)
     */
    private $requirefields = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="liaisonQuestionId", type="integer", nullable=false)
     */
    private $liaisonquestionid = '0';

    /**
     * @var \Admin\Entity\QQuestion
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\QQuestion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="parentQuestion", referencedColumnName="idQuestion")
     * })
     */
    private $parentquestion;

    /**
     * @var \Admin\Entity\QTheme
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\QTheme")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkTheme", referencedColumnName="idTheme")
     * })
     */
    private $idfktheme;



    /**
     * Get idquestion
     *
     * @return integer
     */
    public function getIdquestion()
    {
        return $this->idquestion;
    }

    /**
     * Set content
     *
     * @param string $content
     *
     * @return QQuestion
     */
    public function setContent($content)
    {
        $this->content = $content;

        return $this;
    }

    /**
     * Get content
     *
     * @return string
     */
    public function getContent()
    {
        return $this->content;
    }

    /**
     * Set ordre
     *
     * @param integer $ordre
     *
     * @return QQuestion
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
     * Set txtheaderquestion
     *
     * @param string $txtheaderquestion
     *
     * @return QQuestion
     */
    public function setTxtheaderquestion($txtheaderquestion)
    {
        $this->txtheaderquestion = $txtheaderquestion;

        return $this;
    }

    /**
     * Get txtheaderquestion
     *
     * @return string
     */
    public function getTxtheaderquestion()
    {
        return $this->txtheaderquestion;
    }

    /**
     * Set classimgheaderquestion
     *
     * @param string $classimgheaderquestion
     *
     * @return QQuestion
     */
    public function setClassimgheaderquestion($classimgheaderquestion)
    {
        $this->classimgheaderquestion = $classimgheaderquestion;

        return $this;
    }

    /**
     * Get classimgheaderquestion
     *
     * @return string
     */
    public function getClassimgheaderquestion()
    {
        return $this->classimgheaderquestion;
    }

    /**
     * Set classcolorheaderquestion
     *
     * @param string $classcolorheaderquestion
     *
     * @return QQuestion
     */
    public function setClasscolorheaderquestion($classcolorheaderquestion)
    {
        $this->classcolorheaderquestion = $classcolorheaderquestion;

        return $this;
    }

    /**
     * Get classcolorheaderquestion
     *
     * @return string
     */
    public function getClasscolorheaderquestion()
    {
        return $this->classcolorheaderquestion;
    }

    /**
     * Set isshowhelp
     *
     * @param boolean $isshowhelp
     *
     * @return QQuestion
     */
    public function setIsshowhelp($isshowhelp)
    {
        $this->isshowhelp = $isshowhelp;

        return $this;
    }

    /**
     * Get isshowhelp
     *
     * @return boolean
     */
    public function getIsshowhelp()
    {
        return $this->isshowhelp;
    }

    /**
     * Set isshowinresult
     *
     * @param boolean $isshowinresult
     *
     * @return QQuestion
     */
    public function setIsshowinresult($isshowinresult)
    {
        $this->isshowinresult = $isshowinresult;

        return $this;
    }

    /**
     * Get isshowinresult
     *
     * @return boolean
     */
    public function getIsshowinresult()
    {
        return $this->isshowinresult;
    }

    /**
     * Set requirefields
     *
     * @param boolean $requirefields
     *
     * @return QQuestion
     */
    public function setRequirefields($requirefields)
    {
        $this->requirefields = $requirefields;

        return $this;
    }

    /**
     * Get requirefields
     *
     * @return boolean
     */
    public function getRequirefields()
    {
        return $this->requirefields;
    }

    /**
     * Set liaisonquestionid
     *
     * @param integer $liaisonquestionid
     *
     * @return QQuestion
     */
    public function setLiaisonquestionid($liaisonquestionid)
    {
        $this->liaisonquestionid = $liaisonquestionid;

        return $this;
    }

    /**
     * Get liaisonquestionid
     *
     * @return integer
     */
    public function getLiaisonquestionid()
    {
        return $this->liaisonquestionid;
    }

    /**
     * Set parentquestion
     *
     * @param \Admin\Entity\QQuestion $parentquestion
     *
     * @return QQuestion
     */
    public function setParentquestion(\Admin\Entity\QQuestion $parentquestion = null)
    {
        $this->parentquestion = $parentquestion;

        return $this;
    }

    /**
     * Get parentquestion
     *
     * @return \Admin\Entity\QQuestion
     */
    public function getParentquestion()
    {
        return $this->parentquestion;
    }

    /**
     * Set idfktheme
     *
     * @param \Admin\Entity\QTheme $idfktheme
     *
     * @return QQuestion
     */
    public function setIdfktheme(\Admin\Entity\QTheme $idfktheme = null)
    {
        $this->idfktheme = $idfktheme;

        return $this;
    }

    /**
     * Get idfktheme
     *
     * @return \Admin\Entity\QTheme
     */
    public function getIdfktheme()
    {
        return $this->idfktheme;
    }
}
