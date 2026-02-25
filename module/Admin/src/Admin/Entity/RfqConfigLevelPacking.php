<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqConfigLevelPacking
 *
 * @ORM\Table(name="rfq_config_level_packing")
 * @ORM\Entity
 */
class RfqConfigLevelPacking
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idConfigLevelPacking", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idconfiglevelpacking;

    /**
     * @var integer
     *
     * @ORM\Column(name="levelSeq", type="integer", nullable=false)
     */
    private $levelseq;

    /**
     * @var string
     *
     * @ORM\Column(name="levelName", type="string", length=255, nullable=false)
     */
    private $levelname;

    /**
     * @var integer
     *
     * @ORM\Column(name="levelParent", type="integer", nullable=false)
     */
    private $levelparent;



    /**
     * Get idconfiglevelpacking
     *
     * @return integer
     */
    public function getIdconfiglevelpacking()
    {
        return $this->idconfiglevelpacking;
    }

    /**
     * Set levelseq
     *
     * @param integer $levelseq
     *
     * @return RfqConfigLevelPacking
     */
    public function setLevelseq($levelseq)
    {
        $this->levelseq = $levelseq;

        return $this;
    }

    /**
     * Get levelseq
     *
     * @return integer
     */
    public function getLevelseq()
    {
        return $this->levelseq;
    }

    /**
     * Set levelname
     *
     * @param string $levelname
     *
     * @return RfqConfigLevelPacking
     */
    public function setLevelname($levelname)
    {
        $this->levelname = $levelname;

        return $this;
    }

    /**
     * Get levelname
     *
     * @return string
     */
    public function getLevelname()
    {
        return $this->levelname;
    }

    /**
     * Set levelparent
     *
     * @param integer $levelparent
     *
     * @return RfqConfigLevelPacking
     */
    public function setLevelparent($levelparent)
    {
        $this->levelparent = $levelparent;

        return $this;
    }

    /**
     * Get levelparent
     *
     * @return integer
     */
    public function getLevelparent()
    {
        return $this->levelparent;
    }
}
