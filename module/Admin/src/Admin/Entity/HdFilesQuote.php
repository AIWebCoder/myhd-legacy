<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdFilesQuote
 *
 * @ORM\Table(name="hd_files_quote")
 * @ORM\Entity
 */
class HdFilesQuote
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
     * @var \DateTime
     *
     * @ORM\Column(name="fileDate", type="datetime", nullable=true)
     */
    private $filedate;

    /**
     * @var string
     *
     * @ORM\Column(name="fileName", type="string", length=255, nullable=true)
     */
    private $filename;

    /**
     * @var string
     *
     * @ORM\Column(name="filePath", type="text", length=65535, nullable=false)
     */
    private $filepath;

    /**
     * @var string
     *
     * @ORM\Column(name="fileDesc", type="text", length=65535, nullable=true)
     */
    private $filedesc;

    /**
     * @var string
     *
     * @ORM\Column(name="fileType", type="string", length=45, nullable=true)
     */
    private $filetype;

    /**
     * @var integer
     *
     * @ORM\Column(name="idOffrePrix", type="bigint", nullable=true)
     */
    private $idoffreprix;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkUser", type="bigint", nullable=false)
     */
    private $idfkuser;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkQuote", type="bigint", nullable=false)
     */
    private $idfkquote;

    /**
     * @var boolean
     *
     * @ORM\Column(name="ispartagefrs", type="boolean", nullable=true)
     */
    private $ispartagefrs = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="ispartageclient", type="boolean", nullable=true)
     */
    private $ispartageclient = '0';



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
     * Set filedate
     *
     * @param \DateTime $filedate
     *
     * @return HdFilesQuote
     */
    public function setFiledate($filedate)
    {
        $this->filedate = $filedate;

        return $this;
    }

    /**
     * Get filedate
     *
     * @return \DateTime
     */
    public function getFiledate()
    {
        return $this->filedate;
    }

    /**
     * Set filename
     *
     * @param string $filename
     *
     * @return HdFilesQuote
     */
    public function setFilename($filename)
    {
        $this->filename = $filename;

        return $this;
    }

    /**
     * Get filename
     *
     * @return string
     */
    public function getFilename()
    {
        return $this->filename;
    }

    /**
     * Set filepath
     *
     * @param string $filepath
     *
     * @return HdFilesQuote
     */
    public function setFilepath($filepath)
    {
        $this->filepath = $filepath;

        return $this;
    }

    /**
     * Get filepath
     *
     * @return string
     */
    public function getFilepath()
    {
        return $this->filepath;
    }

    /**
     * Set filedesc
     *
     * @param string $filedesc
     *
     * @return HdFilesQuote
     */
    public function setFiledesc($filedesc)
    {
        $this->filedesc = $filedesc;

        return $this;
    }

    /**
     * Get filedesc
     *
     * @return string
     */
    public function getFiledesc()
    {
        return $this->filedesc;
    }

    /**
     * Set filetype
     *
     * @param string $filetype
     *
     * @return HdFilesQuote
     */
    public function setFiletype($filetype)
    {
        $this->filetype = $filetype;

        return $this;
    }

    /**
     * Get filetype
     *
     * @return string
     */
    public function getFiletype()
    {
        return $this->filetype;
    }

    /**
     * Set idoffreprix
     *
     * @param integer $idoffreprix
     *
     * @return HdFilesQuote
     */
    public function setIdoffreprix($idoffreprix)
    {
        $this->idoffreprix = $idoffreprix;

        return $this;
    }

    /**
     * Get idoffreprix
     *
     * @return integer
     */
    public function getIdoffreprix()
    {
        return $this->idoffreprix;
    }

    /**
     * Set idfkuser
     *
     * @param integer $idfkuser
     *
     * @return HdFilesQuote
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
     * Set idfkquote
     *
     * @param integer $idfkquote
     *
     * @return HdFilesQuote
     */
    public function setIdfkquote($idfkquote)
    {
        $this->idfkquote = $idfkquote;

        return $this;
    }

    /**
     * Get idfkquote
     *
     * @return integer
     */
    public function getIdfkquote()
    {
        return $this->idfkquote;
    }

    /**
     * Set ispartagefrs
     *
     * @param boolean $ispartagefrs
     *
     * @return HdFilesQuote
     */
    public function setIspartagefrs($ispartagefrs)
    {
        $this->ispartagefrs = $ispartagefrs;

        return $this;
    }

    /**
     * Get ispartagefrs
     *
     * @return boolean
     */
    public function getIspartagefrs()
    {
        return $this->ispartagefrs;
    }

    /**
     * Set ispartageclient
     *
     * @param boolean $ispartageclient
     *
     * @return HdFilesQuote
     */
    public function setIspartageclient($ispartageclient)
    {
        $this->ispartageclient = $ispartageclient;

        return $this;
    }

    /**
     * Get ispartageclient
     *
     * @return boolean
     */
    public function getIspartageclient()
    {
        return $this->ispartageclient;
    }
}
