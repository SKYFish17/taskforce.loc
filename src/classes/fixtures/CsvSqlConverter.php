<?php

namespace taskforce\classes\fixtures;

use SplFileObject;
use taskforce\classes\exceptions\CsvSqlConverterException;

class CsvSqlConverter
{
    /**
     * Конвертирует csv файлы в директории в sql
     */
    private string $inputDir;
    private string $outputDir;
    private array $inputFiles = [];
    private string $dbName;

    public function __construct(string $inputDir, string $outputDir, string $dbName)
    {
        $this->inputDir = $inputDir;
        $this->outputDir = $outputDir;
        $this->dbName = $dbName;

        try {
            $this->loadInputFiles();
        } catch (CsvSqlConverterException $e) {
            echo $e->getMessage();
        }
    }

    /**
     * @throws CsvSqlConverterException
     */
    private function loadInputFiles(): void
    {
        if (!is_dir($this->inputDir)) {
            throw new CsvSqlConverterException('Не удалось найти директорию: ' . $this->inputDir);
        }

        foreach (new \DirectoryIterator($this->inputDir) as $fileInfo) {
            if ($fileInfo->isFile() && $fileInfo->getExtension() === 'csv') {
                $this->inputFiles[] = new SplFileObject($fileInfo->getRealPath());
            }
        }
    }

    public function convertFiles(): array {
        $result = [];

        if (count($this->inputFiles)) {
            foreach ($this->inputFiles as $file) {
                $result[] = $this->convert($file);
            }
        }

        return $result;
    }

    /**
     * @param SplFileObject $file
     * @return string
     */
    private function convert(SplFileObject $file): string {
        $file->setFlags(SplFileObject::READ_CSV);

        $result = '';
        $fileName = substr($file->getFilename(), 0, -4);
        $sqlContent = $this->getSqlContent($file, $fileName);

        try {
            $result = $this->save($fileName, $sqlContent);
        } catch (CsvSqlConverterException $e) {
            echo $e->getMessage();
        }

        return $result;
    }

    /**
     * @param SplFileObject $file
     * @param string $fileName
     * @return string
     */
    private function getSqlContent(SplFileObject $file, string $fileName): string {
        $columnNames = $file->fgetcsv();

        $columnNames = array_map(function ($columnName) {
            return "`". addslashes($columnName) . "`";
        }, $columnNames);

        $columnNames = implode(',', $columnNames);

        $sql = "INSERT INTO {$this->dbName}.{$fileName} ({$columnNames}) VALUES";
        foreach ($file as $key => $row) {
            if ($key === 0) {
                continue;
            }

            $row = array_map(function ($e) {
                return "'" . $e . "'";
            }, $row);

            $values = implode(',', $row);

            $sql .= " ({$values}),";
        }

        return substr($sql, 0, -1) . ';';
    }

    /**
     * @param string $fileName
     * @param string $content
     * @return string
     * @throws CsvSqlConverterException
     */
    private function save(string $fileName, string $content): string {
        if (!is_dir($this->outputDir)) {
            throw new CsvSqlConverterException('Не удалось найти директорию: ' . $this->outputDir);
        }

        $filePath = $this->outputDir . DIRECTORY_SEPARATOR . $fileName . '.sql';
        file_put_contents($filePath, $content);

        return $filePath;
    }
}