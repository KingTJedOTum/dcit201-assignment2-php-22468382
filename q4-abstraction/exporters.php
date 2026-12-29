<?php
// Name: King Tei Jedidiah Otum | Student ID: 22468382 | Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count. " . $this->stamp($this->date) . "\n";
    }

    final public function export(array $rows): string
    {
        $columns = $rows === [] ? [] : array_keys(reset($rows));
        $result = $this->formatHeader($columns);
        foreach ($rows as $row) {
            $result .= $this->formatRow($row);
        }
        return $result . $this->formatFooter(count($rows));
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string { return implode(",", $columns) . "\n"; }
    protected function formatRow(array $row): string { return implode(",", $row) . "\n"; }
    public function getFileExtension(): string { return "csv"; }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return "# {$this->title}\n\n| " . implode(" | ", $columns) . " |\n|"
            . str_repeat(" --- |", count($columns)) . "\n";
    }

    protected function formatRow(array $row): string { return "| " . implode(" | ", $row) . " |\n"; }

    protected function formatFooter(int $count): string { return "\n" . parent::formatFooter($count); }

    public function getFileExtension(): string { return "md"; }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir("output")) {
        mkdir("output");
    }
    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}
