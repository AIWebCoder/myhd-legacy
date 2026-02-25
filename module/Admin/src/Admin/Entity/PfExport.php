<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PfExport
 *
 * @ORM\Table(name="pf_export")
 * @ORM\Entity
 */
class PfExport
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
     * @var string
     *
     * @ORM\Column(name="dateprocessed", type="string", length=255, nullable=true)
     */
    private $dateprocessed;

    /**
     * @var string
     *
     * @ORM\Column(name="procedure_name", type="string", length=255, nullable=true)
     */
    private $procedureName;

    /**
     * @var string
     *
     * @ORM\Column(name="procedure_classname", type="string", length=255, nullable=true)
     */
    private $procedureClassname;

    /**
     * @var string
     *
     * @ORM\Column(name="command_name", type="string", length=255, nullable=true)
     */
    private $commandName;

    /**
     * @var string
     *
     * @ORM\Column(name="idprofileproducer", type="string", length=255, nullable=true)
     */
    private $idprofileproducer;

    /**
     * @var string
     *
     * @ORM\Column(name="idprofileowner", type="string", length=255, nullable=true)
     */
    private $idprofileowner;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateexport", type="datetime", nullable=true)
     */
    private $dateexport;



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
     * Set dateprocessed
     *
     * @param string $dateprocessed
     *
     * @return PfExport
     */
    public function setDateprocessed($dateprocessed)
    {
        $this->dateprocessed = $dateprocessed;

        return $this;
    }

    /**
     * Get dateprocessed
     *
     * @return string
     */
    public function getDateprocessed()
    {
        return $this->dateprocessed;
    }

    /**
     * Set procedureName
     *
     * @param string $procedureName
     *
     * @return PfExport
     */
    public function setProcedureName($procedureName)
    {
        $this->procedureName = $procedureName;

        return $this;
    }

    /**
     * Get procedureName
     *
     * @return string
     */
    public function getProcedureName()
    {
        return $this->procedureName;
    }

    /**
     * Set procedureClassname
     *
     * @param string $procedureClassname
     *
     * @return PfExport
     */
    public function setProcedureClassname($procedureClassname)
    {
        $this->procedureClassname = $procedureClassname;

        return $this;
    }

    /**
     * Get procedureClassname
     *
     * @return string
     */
    public function getProcedureClassname()
    {
        return $this->procedureClassname;
    }

    /**
     * Set commandName
     *
     * @param string $commandName
     *
     * @return PfExport
     */
    public function setCommandName($commandName)
    {
        $this->commandName = $commandName;

        return $this;
    }

    /**
     * Get commandName
     *
     * @return string
     */
    public function getCommandName()
    {
        return $this->commandName;
    }

    /**
     * Set idprofileproducer
     *
     * @param string $idprofileproducer
     *
     * @return PfExport
     */
    public function setIdprofileproducer($idprofileproducer)
    {
        $this->idprofileproducer = $idprofileproducer;

        return $this;
    }

    /**
     * Get idprofileproducer
     *
     * @return string
     */
    public function getIdprofileproducer()
    {
        return $this->idprofileproducer;
    }

    /**
     * Set idprofileowner
     *
     * @param string $idprofileowner
     *
     * @return PfExport
     */
    public function setIdprofileowner($idprofileowner)
    {
        $this->idprofileowner = $idprofileowner;

        return $this;
    }

    /**
     * Get idprofileowner
     *
     * @return string
     */
    public function getIdprofileowner()
    {
        return $this->idprofileowner;
    }

    /**
     * Set dateexport
     *
     * @param \DateTime $dateexport
     *
     * @return PfExport
     */
    public function setDateexport($dateexport)
    {
        $this->dateexport = $dateexport;

        return $this;
    }

    /**
     * Get dateexport
     *
     * @return \DateTime
     */
    public function getDateexport()
    {
        return $this->dateexport;
    }
}
