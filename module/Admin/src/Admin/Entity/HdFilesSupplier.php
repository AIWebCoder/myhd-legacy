<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdFilesSupplier
 *
 * @ORM\Table(name="hd_files_supplier")
 * @ORM\Entity
 */
class HdFilesSupplier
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
     * @ORM\Column(name="description", type="text", length=65535, nullable=true)
     */
    private $description;

    /**
     * @var string
     *
     * @ORM\Column(name="path", type="text", length=65535, nullable=false)
     */
    private $path;

    /**
     * @var string
     *
     * @ORM\Column(name="typeFile", type="string", length=45, nullable=true)
     */
    private $typefile;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkSupplier", type="bigint", nullable=false)
     */
    private $idfksupplier;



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
     * @return HdFilesSupplier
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
     * @return HdFilesSupplier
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
     * Set description
     *
     * @param string $description
     *
     * @return HdFilesSupplier
     */
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Get description
     *
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set path
     *
     * @param string $path
     *
     * @return HdFilesSupplier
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
     * Set typefile
     *
     * @param string $typefile
     *
     * @return HdFilesSupplier
     */
    public function setTypefile($typefile)
    {
        $this->typefile = $typefile;

        return $this;
    }

    /**
     * Get typefile
     *
     * @return string
     */
    public function getTypefile()
    {
        return $this->typefile;
    }

    /**
     * Set idfksupplier
     *
     * @param integer $idfksupplier
     *
     * @return HdFilesSupplier
     */
    public function setIdfksupplier($idfksupplier)
    {
        $this->idfksupplier = $idfksupplier;

        return $this;
    }

    /**
     * Get idfksupplier
     *
     * @return integer
     */
    public function getIdfksupplier()
    {
        return $this->idfksupplier;
    }
}
