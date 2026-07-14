<?php

namespace App\Helpers;

class Datatable
{
    protected $request;
    protected $query;
    protected $columns = [];

    protected $start;
    protected $length;
    protected $search;

    public function __construct($request, $query)
    {
        $this->request = $request;
        $this->query   = $query;

        $this->start  = (int) $request->get('start', 0);
        $this->length = (int) $request->get('length', 10);
        $this->search = data_get($request->all(), 'search.value', '');
    }

    public static function make($request, $query)
    {
        return new static($request, $query);
    }

    public function query()
    {
        return $this->query;
    }

    public function setQuery($query)
    {
        $this->query = $query;
        return $this;
    }

    public function addColumn(\Closure $callback)
    {
        $this->columns[] = $callback;
        return $this;
    }

    public function response()
    {
        $recordsTotal    = (clone $this->query)->count();
        $recordsFiltered = (clone $this->query)->count();

        $query = (clone $this->query);

        if ($this->length > 0) {
            $items = $query->skip($this->start)->take($this->length)->cursor();
        } else {
            $items = $query->cursor();
        }

        $rows = [];
        foreach ($items as $item) {
            $row = [];
            foreach ($this->columns as $callback) {
                $row[] = $callback($item);
            }
            $rows[] = $row;
        }

        return response()->json([
            'draw'            => intval($this->request->get('draw')),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $rows,
            'start'             => $this->start,
            'length'             => $this->length
        ]);
    }
}
