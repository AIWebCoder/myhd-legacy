<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Mark
 *
 * @ORM\Table(name="mark", indexes={@ORM\Index(name="userid", columns={"userid", "jobid"}), @ORM\Index(name="jobid", columns={"jobid"}), @ORM\Index(name="IDX_6674F271F132696E", columns={"userid"})})
 * @ORM\Entity
 */
class Mark
{
    /**
     * @var string
     *
     * @ORM\Column(name="id", type="string", length=255, nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="document_filename", type="string", length=255, nullable=true)
     */
    private $documentFilename;

    /**
     * @var string
     *
     * @ORM\Column(name="document_relative_path", type="string", length=255, nullable=true)
     */
    private $documentRelativePath;

    /**
     * @var string
     *
     * @ORM\Column(name="selection_text", type="text", length=65535, nullable=true)
     */
    private $selectionText;

    /**
     * @var integer
     *
     * @ORM\Column(name="has_selection", type="integer", nullable=true)
     */
    private $hasSelection;

    /**
     * @var string
     *
     * @ORM\Column(name="color", type="string", length=7, nullable=true)
     */
    private $color;

    /**
     * @var string
     *
     * @ORM\Column(name="selection_info", type="string", length=30, nullable=true)
     */
    private $selectionInfo;

    /**
     * @var boolean
     *
     * @ORM\Column(name="readonly", type="boolean", nullable=true)
     */
    private $readonly;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=30, nullable=true)
     */
    private $type;

    /**
     * @var string
     *
     * @ORM\Column(name="displayFormat", type="string", length=30, nullable=true)
     */
    private $displayformat;

    /**
     * @var string
     *
     * @ORM\Column(name="note", type="text", length=65535, nullable=true)
     */
    private $note;

    /**
     * @var integer
     *
     * @ORM\Column(name="pageIndex", type="integer", nullable=true)
     */
    private $pageindex;

    /**
     * @var float
     *
     * @ORM\Column(name="positionX", type="float", precision=10, scale=0, nullable=true)
     */
    private $positionx;

    /**
     * @var float
     *
     * @ORM\Column(name="positionY", type="float", precision=10, scale=0, nullable=true)
     */
    private $positiony;

    /**
     * @var integer
     *
     * @ORM\Column(name="width", type="integer", nullable=true)
     */
    private $width;

    /**
     * @var integer
     *
     * @ORM\Column(name="height", type="integer", nullable=true)
     */
    private $height;

    /**
     * @var boolean
     *
     * @ORM\Column(name="collapsed", type="boolean", nullable=true)
     */
    private $collapsed;

    /**
     * @var string
     *
     * @ORM\Column(name="points", type="text", length=65535, nullable=true)
     */
    private $points;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="datecreated", type="datetime", nullable=true)
     */
    private $datecreated;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="datechanged", type="datetime", nullable=true)
     */
    private $datechanged;

    /**
     * @var string
     *
     * @ORM\Column(name="author", type="string", length=30, nullable=true)
     */
    private $author;

    /**
     * @var string
     *
     * @ORM\Column(name="versiondoc", type="string", length=45, nullable=true)
     */
    private $versiondoc;

    /**
     * @var \Admin\Entity\Job
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Job")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="jobid", referencedColumnName="idJob")
     * })
     */
    private $jobid;

    /**
     * @var \Admin\Entity\User
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\User")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="userid", referencedColumnName="idUser")
     * })
     */
    private $userid;



    /**
     * Get id
     *
     * @return string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set documentFilename
     *
     * @param string $documentFilename
     *
     * @return Mark
     */
    public function setDocumentFilename($documentFilename)
    {
        $this->documentFilename = $documentFilename;

        return $this;
    }

    /**
     * Get documentFilename
     *
     * @return string
     */
    public function getDocumentFilename()
    {
        return $this->documentFilename;
    }

    /**
     * Set documentRelativePath
     *
     * @param string $documentRelativePath
     *
     * @return Mark
     */
    public function setDocumentRelativePath($documentRelativePath)
    {
        $this->documentRelativePath = $documentRelativePath;

        return $this;
    }

    /**
     * Get documentRelativePath
     *
     * @return string
     */
    public function getDocumentRelativePath()
    {
        return $this->documentRelativePath;
    }

    /**
     * Set selectionText
     *
     * @param string $selectionText
     *
     * @return Mark
     */
    public function setSelectionText($selectionText)
    {
        $this->selectionText = $selectionText;

        return $this;
    }

    /**
     * Get selectionText
     *
     * @return string
     */
    public function getSelectionText()
    {
        return $this->selectionText;
    }

    /**
     * Set hasSelection
     *
     * @param integer $hasSelection
     *
     * @return Mark
     */
    public function setHasSelection($hasSelection)
    {
        $this->hasSelection = $hasSelection;

        return $this;
    }

    /**
     * Get hasSelection
     *
     * @return integer
     */
    public function getHasSelection()
    {
        return $this->hasSelection;
    }

    /**
     * Set color
     *
     * @param string $color
     *
     * @return Mark
     */
    public function setColor($color)
    {
        $this->color = $color;

        return $this;
    }

    /**
     * Get color
     *
     * @return string
     */
    public function getColor()
    {
        return $this->color;
    }

    /**
     * Set selectionInfo
     *
     * @param string $selectionInfo
     *
     * @return Mark
     */
    public function setSelectionInfo($selectionInfo)
    {
        $this->selectionInfo = $selectionInfo;

        return $this;
    }

    /**
     * Get selectionInfo
     *
     * @return string
     */
    public function getSelectionInfo()
    {
        return $this->selectionInfo;
    }

    /**
     * Set readonly
     *
     * @param boolean $readonly
     *
     * @return Mark
     */
    public function setReadonly($readonly)
    {
        $this->readonly = $readonly;

        return $this;
    }

    /**
     * Get readonly
     *
     * @return boolean
     */
    public function getReadonly()
    {
        return $this->readonly;
    }

    /**
     * Set type
     *
     * @param string $type
     *
     * @return Mark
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
     * Set displayformat
     *
     * @param string $displayformat
     *
     * @return Mark
     */
    public function setDisplayformat($displayformat)
    {
        $this->displayformat = $displayformat;

        return $this;
    }

    /**
     * Get displayformat
     *
     * @return string
     */
    public function getDisplayformat()
    {
        return $this->displayformat;
    }

    /**
     * Set note
     *
     * @param string $note
     *
     * @return Mark
     */
    public function setNote($note)
    {
        $this->note = $note;

        return $this;
    }

    /**
     * Get note
     *
     * @return string
     */
    public function getNote()
    {
        return $this->note;
    }

    /**
     * Set pageindex
     *
     * @param integer $pageindex
     *
     * @return Mark
     */
    public function setPageindex($pageindex)
    {
        $this->pageindex = $pageindex;

        return $this;
    }

    /**
     * Get pageindex
     *
     * @return integer
     */
    public function getPageindex()
    {
        return $this->pageindex;
    }

    /**
     * Set positionx
     *
     * @param float $positionx
     *
     * @return Mark
     */
    public function setPositionx($positionx)
    {
        $this->positionx = $positionx;

        return $this;
    }

    /**
     * Get positionx
     *
     * @return float
     */
    public function getPositionx()
    {
        return $this->positionx;
    }

    /**
     * Set positiony
     *
     * @param float $positiony
     *
     * @return Mark
     */
    public function setPositiony($positiony)
    {
        $this->positiony = $positiony;

        return $this;
    }

    /**
     * Get positiony
     *
     * @return float
     */
    public function getPositiony()
    {
        return $this->positiony;
    }

    /**
     * Set width
     *
     * @param integer $width
     *
     * @return Mark
     */
    public function setWidth($width)
    {
        $this->width = $width;

        return $this;
    }

    /**
     * Get width
     *
     * @return integer
     */
    public function getWidth()
    {
        return $this->width;
    }

    /**
     * Set height
     *
     * @param integer $height
     *
     * @return Mark
     */
    public function setHeight($height)
    {
        $this->height = $height;

        return $this;
    }

    /**
     * Get height
     *
     * @return integer
     */
    public function getHeight()
    {
        return $this->height;
    }

    /**
     * Set collapsed
     *
     * @param boolean $collapsed
     *
     * @return Mark
     */
    public function setCollapsed($collapsed)
    {
        $this->collapsed = $collapsed;

        return $this;
    }

    /**
     * Get collapsed
     *
     * @return boolean
     */
    public function getCollapsed()
    {
        return $this->collapsed;
    }

    /**
     * Set points
     *
     * @param string $points
     *
     * @return Mark
     */
    public function setPoints($points)
    {
        $this->points = $points;

        return $this;
    }

    /**
     * Get points
     *
     * @return string
     */
    public function getPoints()
    {
        return $this->points;
    }

    /**
     * Set datecreated
     *
     * @param \DateTime $datecreated
     *
     * @return Mark
     */
    public function setDatecreated($datecreated)
    {
        $this->datecreated = $datecreated;

        return $this;
    }

    /**
     * Get datecreated
     *
     * @return \DateTime
     */
    public function getDatecreated()
    {
        return $this->datecreated;
    }

    /**
     * Set datechanged
     *
     * @param \DateTime $datechanged
     *
     * @return Mark
     */
    public function setDatechanged($datechanged)
    {
        $this->datechanged = $datechanged;

        return $this;
    }

    /**
     * Get datechanged
     *
     * @return \DateTime
     */
    public function getDatechanged()
    {
        return $this->datechanged;
    }

    /**
     * Set author
     *
     * @param string $author
     *
     * @return Mark
     */
    public function setAuthor($author)
    {
        $this->author = $author;

        return $this;
    }

    /**
     * Get author
     *
     * @return string
     */
    public function getAuthor()
    {
        return $this->author;
    }

    /**
     * Set versiondoc
     *
     * @param string $versiondoc
     *
     * @return Mark
     */
    public function setVersiondoc($versiondoc)
    {
        $this->versiondoc = $versiondoc;

        return $this;
    }

    /**
     * Get versiondoc
     *
     * @return string
     */
    public function getVersiondoc()
    {
        return $this->versiondoc;
    }

    /**
     * Set jobid
     *
     * @param \Admin\Entity\Job $jobid
     *
     * @return Mark
     */
    public function setJobid(\Admin\Entity\Job $jobid = null)
    {
        $this->jobid = $jobid;

        return $this;
    }

    /**
     * Get jobid
     *
     * @return \Admin\Entity\Job
     */
    public function getJobid()
    {
        return $this->jobid;
    }

    /**
     * Set userid
     *
     * @param \Admin\Entity\User $userid
     *
     * @return Mark
     */
    public function setUserid(\Admin\Entity\User $userid = null)
    {
        $this->userid = $userid;

        return $this;
    }

    /**
     * Get userid
     *
     * @return \Admin\Entity\User
     */
    public function getUserid()
    {
        return $this->userid;
    }
}
