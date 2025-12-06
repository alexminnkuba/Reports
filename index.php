<?php
trait DateTrait
{
    protected $date;

    protected function initDate()
    {
        $this->date = new DateTime();
    }
    public function getFormattedDate(string $format = "Y-m-d H:i:s")
    {
        return $this->date->format($format);
    }
}

interface IReportInterface
{
    public function generate();
    public function getName();
}

abstract class AbstractReport implements IReportInterface
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function getName()
    {
        return get_class($this);
    }

    abstract public function generate();
}

class PdfReport extends AbstractReport
{
    use DateTrait;

    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->initDate();
    }

    public function generate()
    {
        $dataString = json_encode($this->data);
        return "PDF отчет от: " . $this->getFormattedDate() . ": " . $dataString;
    }
}

class HtmlReport extends AbstractReport
{
    use DateTrait;

    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->initDate();
    }

    public function generate()
    {
        $dataString = json_encode($this->data);
        return "<h2>HTML отчет от: " . $this->getFormattedDate() . "</h2><pre>" . $dataString . "</pre>";
    }
}

class CsvReport extends AbstractReport
{
    use DateTrait;

    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->initDate();
    }

    public function generate()
    {
        $csv = "CSV отчет от: " . $this->getFormattedDate() . "<br>";
        if (!empty($this->data)) {
            $headers = implode(' | ', array_keys($this->data[0] ?? $this->data));
            $csv .= $headers . "<br>";
            foreach ($this->data as $row) {
                $csv .= implode(' | ', (array)$row) . "<br>";
            }
        }
        return $csv;
    }
}

class ReportManager
{
    private IReportInterface $report;

    public function __construct(IReportInterface $report)
    {
        $this->report = $report;
    }

    public function generateAndSave()
    {
        $content = $this->report->generate();
        $name = $this->report->getName();
        echo "Создан отчет: $name";
        echo "<br>";
        echo "Данные: $content";
        echo "<br>";
    }
}

$data = [
    ['id' => 1, 'name' => 'Item 1', 'price' => 10.5],
    ['id' => 2, 'name' => 'Item 2', 'price' => 20.0]
];

$pdf = new PdfReport($data);
$manager = new ReportManager($pdf);
$manager->generateAndSave();

echo "<br>";

$html = new HtmlReport($data);
$manager = new ReportManager($html);
$manager->generateAndSave();

echo "<br>";

$csv = new CsvReport($data);
$manager = new ReportManager($csv);
$manager->generateAndSave();
