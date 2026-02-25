<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdFilesGlobal
 *
 * @ORM\Table(name="hd_files_global")
 * @ORM\Entity
 */
class HdFilesGlobal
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
     * @var \DateTime
     *
     * @ORM\Column(name="uploadDate", type="datetime", nullable=true)
     */
    private $uploaddate;

    /**
     * @var string
     *
     * @ORM\Column(name="nameFile", type="string", length=255, nullable=false)
     */
    private $namefile;

    /**
     * @var string
     *
     * @ORM\Column(name="urlNewsLetterFile", type="text", length=65535, nullable=true)
     */
    private $urlnewsletterfile;

    /**
     * @var string
     *
     * @ORM\Column(name="nameNewsletter", type="string", length=255, nullable=true)
     */
    private $namenewsletter;

    /**
     * @var string
     *
     * @ORM\Column(name="path", type="text", length=65535, nullable=false)
     */
    private $path;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isHtmlNewsletter", type="boolean", nullable=true)
     */
    private $ishtmlnewsletter = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="codeHtmlNewsLetter", type="text", length=65535, nullable=true)
     */
    private $codehtmlnewsletter;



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
     * Set uploaddate
     *
     * @param \DateTime $uploaddate
     *
     * @return HdFilesGlobal
     */
    public function setUploaddate($uploaddate)
    {
        $this->uploaddate = $uploaddate;

        return $this;
    }

    /**
     * Get uploaddate
     *
     * @return \DateTime
     */
    public function getUploaddate()
    {
        return $this->uploaddate;
    }

    /**
     * Set namefile
     *
     * @param string $namefile
     *
     * @return HdFilesGlobal
     */
    public function setNamefile($namefile)
    {
        $this->namefile = $namefile;

        return $this;
    }

    /**
     * Get namefile
     *
     * @return string
     */
    public function getNamefile()
    {
        return $this->namefile;
    }

    /**
     * Set urlnewsletterfile
     *
     * @param string $urlnewsletterfile
     *
     * @return HdFilesGlobal
     */
    public function setUrlnewsletterfile($urlnewsletterfile)
    {
        $this->urlnewsletterfile = $urlnewsletterfile;

        return $this;
    }

    /**
     * Get urlnewsletterfile
     *
     * @return string
     */
    public function getUrlnewsletterfile()
    {
        return $this->urlnewsletterfile;
    }

    /**
     * Set namenewsletter
     *
     * @param string $namenewsletter
     *
     * @return HdFilesGlobal
     */
    public function setNamenewsletter($namenewsletter)
    {
        $this->namenewsletter = $namenewsletter;

        return $this;
    }

    /**
     * Get namenewsletter
     *
     * @return string
     */
    public function getNamenewsletter()
    {
        return $this->namenewsletter;
    }

    /**
     * Set path
     *
     * @param string $path
     *
     * @return HdFilesGlobal
     */
    public function setPath($path)
    {
        $this->path = $path;

        return $this;
    }

    /**
     * Get path
     *
     * @return string
     */
    public function getPath()
    {
        return $this->path;
    }

    /**
     * Set ishtmlnewsletter
     *
     * @param boolean $ishtmlnewsletter
     *
     * @return HdFilesGlobal
     */
    public function setIshtmlnewsletter($ishtmlnewsletter)
    {
        $this->ishtmlnewsletter = $ishtmlnewsletter;

        return $this;
    }

    /**
     * Get ishtmlnewsletter
     *
     * @return boolean
     */
    public function getIshtmlnewsletter()
    {
        return $this->ishtmlnewsletter;
    }

    /**
     * Set codehtmlnewsletter
     *
     * @param string $codehtmlnewsletter
     *
     * @return HdFilesGlobal
     */
    public function setCodehtmlnewsletter($codehtmlnewsletter)
    {
        $this->codehtmlnewsletter = $codehtmlnewsletter;

        return $this;
    }

    /**
     * Get codehtmlnewsletter
     *
     * @return string
     */
    public function getCodehtmlnewsletter()
    {
        return $this->codehtmlnewsletter;
    }
}
