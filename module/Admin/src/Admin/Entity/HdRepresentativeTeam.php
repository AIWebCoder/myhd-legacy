<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdRepresentativeTeam
 *
 * @ORM\Table(name="hd_representative_team")
 * @ORM\Entity
 */
class HdRepresentativeTeam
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
     * @var integer
     *
     * @ORM\Column(name="idRepresentative", type="bigint", nullable=false)
     */
    private $idrepresentative;

    /**
     * @var integer
     *
     * @ORM\Column(name="idTeam", type="bigint", nullable=false)
     */
    private $idteam;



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
     * Set idrepresentative
     *
     * @param integer $idrepresentative
     *
     * @return HdRepresentativeTeam
     */
    public function setIdrepresentative($idrepresentative)
    {
        $this->idrepresentative = $idrepresentative;

        return $this;
    }

    /**
     * Get idrepresentative
     *
     * @return integer
     */
    public function getIdrepresentative()
    {
        return $this->idrepresentative;
    }

    /**
     * Set idteam
     *
     * @param integer $idteam
     *
     * @return HdRepresentativeTeam
     */
    public function setIdteam($idteam)
    {
        $this->idteam = $idteam;

        return $this;
    }

    /**
     * Get idteam
     *
     * @return integer
     */
    public function getIdteam()
    {
        return $this->idteam;
    }
}
