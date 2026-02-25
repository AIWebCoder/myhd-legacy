<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RDunningPiece
 *
 * @ORM\Table(name="r_dunning_piece", indexes={@ORM\Index(name="fk_r_dunning_piece_r_piece1_idx", columns={"idfk_piece"}), @ORM\Index(name="fk_r_dunning_piece_r_dunning_process1_idx", columns={"idfk_dunning"})})
 * @ORM\Entity
 */
class RDunningPiece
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
     * @var string
     *
     * @ORM\Column(name="deadline_type", type="string", length=45, nullable=true)
     */
    private $deadlineType;

    /**
     * @var \Admin\Entity\RDunningProcess
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RDunningProcess")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfk_dunning", referencedColumnName="id")
     * })
     */
    private $idfkDunning;

    /**
     * @var \Admin\Entity\RPiece
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RPiece")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfk_piece", referencedColumnName="id_piece")
     * })
     */
    private $idfkPiece;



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
     * Set deadlineType
     *
     * @param string $deadlineType
     *
     * @return RDunningPiece
     */
    public function setDeadlineType($deadlineType)
    {
        $this->deadlineType = $deadlineType;

        return $this;
    }

    /**
     * Get deadlineType
     *
     * @return string
     */
    public function getDeadlineType()
    {
        return $this->deadlineType;
    }

    /**
     * Set idfkDunning
     *
     * @param \Admin\Entity\RDunningProcess $idfkDunning
     *
     * @return RDunningPiece
     */
    public function setIdfkDunning(\Admin\Entity\RDunningProcess $idfkDunning = null)
    {
        $this->idfkDunning = $idfkDunning;

        return $this;
    }

    /**
     * Get idfkDunning
     *
     * @return \Admin\Entity\RDunningProcess
     */
    public function getIdfkDunning()
    {
        return $this->idfkDunning;
    }

    /**
     * Set idfkPiece
     *
     * @param \Admin\Entity\RPiece $idfkPiece
     *
     * @return RDunningPiece
     */
    public function setIdfkPiece(\Admin\Entity\RPiece $idfkPiece = null)
    {
        $this->idfkPiece = $idfkPiece;

        return $this;
    }

    /**
     * Get idfkPiece
     *
     * @return \Admin\Entity\RPiece
     */
    public function getIdfkPiece()
    {
        return $this->idfkPiece;
    }
}
