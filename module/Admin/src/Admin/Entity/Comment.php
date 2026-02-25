<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Comment
 *
 * @ORM\Table(name="comment", indexes={@ORM\Index(name="fk_comment_user1_idx", columns={"userIduser"}), @ORM\Index(name="idJob", columns={"idJob"}), @ORM\Index(name="idJobBat", columns={"idJobBat"}), @ORM\Index(name="userIduser", columns={"userIduser"}), @ORM\Index(name="userIduser_2", columns={"userIduser"})})
 * @ORM\Entity
 */
class Comment
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idComment", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idcomment;

    /**
     * @var string
     *
     * @ORM\Column(name="contentComment", type="text", length=65535, nullable=false)
     */
    private $contentcomment;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateComment", type="datetime", nullable=false)
     */
    private $datecomment;

    /**
     * @var integer
     *
     * @ORM\Column(name="parentid", type="bigint", nullable=true)
     */
    private $parentid;

    /**
     * @var integer
     *
     * @ORM\Column(name="userIduser", type="integer", nullable=false)
     */
    private $useriduser;

    /**
     * @var integer
     *
     * @ORM\Column(name="idJob", type="bigint", nullable=false)
     */
    private $idjob;

    /**
     * @var integer
     *
     * @ORM\Column(name="idJobBat", type="bigint", nullable=true)
     */
    private $idjobbat;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isfournisseur", type="boolean", nullable=true)
     */
    private $isfournisseur = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isreadyadmin", type="boolean", nullable=true)
     */
    private $isreadyadmin;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isreadyfrs", type="boolean", nullable=true)
     */
    private $isreadyfrs;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isreadyclient", type="boolean", nullable=true)
     */
    private $isreadyclient;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isclientcmt", type="boolean", nullable=true)
     */
    private $isclientcmt;



    /**
     * Get idcomment
     *
     * @return integer
     */
    public function getIdcomment()
    {
        return $this->idcomment;
    }

    /**
     * Set contentcomment
     *
     * @param string $contentcomment
     *
     * @return Comment
     */
    public function setContentcomment($contentcomment)
    {
        $this->contentcomment = $contentcomment;

        return $this;
    }

    /**
     * Get contentcomment
     *
     * @return string
     */
    public function getContentcomment()
    {
        return $this->contentcomment;
    }

    /**
     * Set datecomment
     *
     * @param \DateTime $datecomment
     *
     * @return Comment
     */
    public function setDatecomment($datecomment)
    {
        $this->datecomment = $datecomment;

        return $this;
    }

    /**
     * Get datecomment
     *
     * @return \DateTime
     */
    public function getDatecomment()
    {
        return $this->datecomment;
    }

    /**
     * Set parentid
     *
     * @param integer $parentid
     *
     * @return Comment
     */
    public function setParentid($parentid)
    {
        $this->parentid = $parentid;

        return $this;
    }

    /**
     * Get parentid
     *
     * @return integer
     */
    public function getParentid()
    {
        return $this->parentid;
    }

    /**
     * Set useriduser
     *
     * @param integer $useriduser
     *
     * @return Comment
     */
    public function setUseriduser($useriduser)
    {
        $this->useriduser = $useriduser;

        return $this;
    }

    /**
     * Get useriduser
     *
     * @return integer
     */
    public function getUseriduser()
    {
        return $this->useriduser;
    }

    /**
     * Set idjob
     *
     * @param integer $idjob
     *
     * @return Comment
     */
    public function setIdjob($idjob)
    {
        $this->idjob = $idjob;

        return $this;
    }

    /**
     * Get idjob
     *
     * @return integer
     */
    public function getIdjob()
    {
        return $this->idjob;
    }

    /**
     * Set idjobbat
     *
     * @param integer $idjobbat
     *
     * @return Comment
     */
    public function setIdjobbat($idjobbat)
    {
        $this->idjobbat = $idjobbat;

        return $this;
    }

    /**
     * Get idjobbat
     *
     * @return integer
     */
    public function getIdjobbat()
    {
        return $this->idjobbat;
    }

    /**
     * Set isfournisseur
     *
     * @param boolean $isfournisseur
     *
     * @return Comment
     */
    public function setIsfournisseur($isfournisseur)
    {
        $this->isfournisseur = $isfournisseur;

        return $this;
    }

    /**
     * Get isfournisseur
     *
     * @return boolean
     */
    public function getIsfournisseur()
    {
        return $this->isfournisseur;
    }

    /**
     * Set isreadyadmin
     *
     * @param boolean $isreadyadmin
     *
     * @return Comment
     */
    public function setIsreadyadmin($isreadyadmin)
    {
        $this->isreadyadmin = $isreadyadmin;

        return $this;
    }

    /**
     * Get isreadyadmin
     *
     * @return boolean
     */
    public function getIsreadyadmin()
    {
        return $this->isreadyadmin;
    }

    /**
     * Set isreadyfrs
     *
     * @param boolean $isreadyfrs
     *
     * @return Comment
     */
    public function setIsreadyfrs($isreadyfrs)
    {
        $this->isreadyfrs = $isreadyfrs;

        return $this;
    }

    /**
     * Get isreadyfrs
     *
     * @return boolean
     */
    public function getIsreadyfrs()
    {
        return $this->isreadyfrs;
    }

    /**
     * Set isreadyclient
     *
     * @param boolean $isreadyclient
     *
     * @return Comment
     */
    public function setIsreadyclient($isreadyclient)
    {
        $this->isreadyclient = $isreadyclient;

        return $this;
    }

    /**
     * Get isreadyclient
     *
     * @return boolean
     */
    public function getIsreadyclient()
    {
        return $this->isreadyclient;
    }

    /**
     * Set isclientcmt
     *
     * @param boolean $isclientcmt
     *
     * @return Comment
     */
    public function setIsclientcmt($isclientcmt)
    {
        $this->isclientcmt = $isclientcmt;

        return $this;
    }

    /**
     * Get isclientcmt
     *
     * @return boolean
     */
    public function getIsclientcmt()
    {
        return $this->isclientcmt;
    }
}
