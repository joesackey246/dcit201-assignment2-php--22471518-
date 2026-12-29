<?php
// Name: Joseph Sackey | Student ID: 22471518 | Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string { return "Generated on $date"; }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "$count records. " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $lines = [$this->formatHeader(array_keys($rows[0] ?? []))];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines) . "\n";
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string { return $this->formatRow($columns); }

    // Quote a value only if it holds a comma, quote or line break.
    protected function formatRow(array $row): string
    {
        $cells = array_map(function ($value): string {
            $value = (string) $value;
            return preg_match('/[",\r\n]/', $value)
                ? '"' . str_replace('"', '""', $value) . '"'
                : $value;
        }, $row);
        return implode(',', $cells);
    }

    public function getFileExtension(): string { return 'csv'; }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n"
            . $this->formatRow(array_fill(0, count($columns), '---'));
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(fn($v): string => str_replace('|', '\|', (string) $v), $row);
        return '| ' . implode(' | ', $cells) . ' |';
    }

    // Blank line so the footer is not read as part of the table.
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string { return 'md'; }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = 'output';
    if (!is_dir($folder)) {
        mkdir($folder);
    }
    $path = "$folder/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}
