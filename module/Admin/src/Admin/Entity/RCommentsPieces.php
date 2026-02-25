<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RCommentsPieces
 *
 * @ORM\Table(name="r_comments_pieces", indexes={@ORM\Index(name="parent_id", columns={"parent_id"})})
 * @ORM\Entity
 */
class RCommentsPieces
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
     * @ORM\Column(name="date", type="datetime", nullable=false)
     */
    private $date;

    /**
     * @var string
     *
     * @ORM\Column(name="comment", type="text", length=65535, nullable=false)
     */
    private $comment;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfk_customer", type="bigint", nullable=false)
     */
    private $idfkCustomer;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfk_user", type="bigint", nullable=false)
     */
    private $idfkUser;

    /**
     * @var string
     *
     * @ORM\Column(name="ids_users", type="text", length=65535, nullable=true)
     */
    private $idsUsers;

    /**
     * @var string
     *
     * @ORM\Column(name="ids_pieces", type="text", length=65535, nullable=true)
     */
    private $idsPieces;

    /**
     * @var \Admin\Entity\RCommentsPieces
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RCommentsPieces")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="parent_id", referencedColumnName="id")
     * })
     */
    private $parent;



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
     * Set date
     *
     * @param \DateTime $date
     *
     * @return RCommentsPieces
     */
    public function setDate($date)
    {
        $this->date = $date;

        return $this;
    }

    /**
     * Get date
     *
     * @return \DateTime
     */
    public function getDate()
    {
        return $this->date;
    }

    /**
     * Set comment
     *
     * @param string $comment
     *
     * @return RCommentsPieces
     */
    public function setComment($comment)
    {
        $this->comment = $comment;

        return $this;
    }

    /**
     * Get comment
     *
     * @return string
     */
    public function getComment()
    {
        return $this->comment;
    }

    /**
     * Set idfkCustomer
     *
     * @param integer $idfkCustomer
     *
     * @return RCommentsPieces
     */
    public function setIdfkCustomer($idfkCustomer)
    {
        $this->idfkCustomer = $idfkCustomer;

        return $this;
    }

    /**
     * Get idfkCustomer
     *
     * @return integer
     */
    public function getIdfkCustomer()
    {
        return $this->idfkCustomer;
    }

    /**
     * Set idfkUser
     *
     * @param integer $idfkUser
     *
     * @return RCommentsPieces
     */
    public function setIdfkUser($idfkUser)
    {
        $this->idfkUser = $idfkUser;

        return $this;
    }

    /**
     * Get idfkUser
     *
     * @return integer
     */
    public function getIdfkUser()
    {
        return $this->idfkUser;
    }

    /**
     * Set idsUsers
     *
     * @param string $idsUsers
     *
     * @return RCommentsPieces
     */
    public function setIdsUsers($idsUsers)
    {
        $this->idsUsers = $idsUsers;

        return $this;
    }

    /**
     * Get idsUsers
     *
     * @return string
     */
    public function getIdsUsers()
    {
        return $this->idsUsers;
    }

    /**
     * Set idsPieces
     *
     * @param string $idsPieces
     *
     * @return RCommentsPieces
     */
    public function setIdsPieces($idsPieces)
    {
        $this->idsPieces = $idsPieces;

        return $this;
    }

    /**
     * Get idsPieces
     *
     * @return string
     */
    public function getIdsPieces()
    {
        return $this->idsPieces;
    }

    /**
     * Set parent
     *
     * @param \Admin\Entity\RCommentsPieces $parent
     *
     * @return RCommentsPieces
     */
    public function setParent(\Admin\Entity\RCommentsPieces $parent = null)
    {
        $this->parent = $parent;

        return $this;
    }

    /**
     * Get parent
     *
     * @return \Admin\Entity\RCommentsPieces
     */
    public function getParent()
    {
        return $this->parent;
    }
}
