@extends('layouts.app')

@section('title', 'إدارة المساعدات')

@section('content')
    <div class="page-header">
        <h1>إدارة المساعدات</h1>
        <a class="button" href="/aids/create">+ إضافة مساعدة</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>الرقم</th>
                    <th>النوع</th>
                    <th>القيمة</th>
                    <th>تاريخ المساعدة</th>
                    <th>رقم اليتيم</th>
                    <th>رقم الكفالة</th>
                    <th>رقم الاحتياج</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>غذائية</td>
                    <td>150</td>
                    <td>2026-01-01</td>
                    <td>1</td>
                    <td>بدون ارتباط</td>
                    <td>بدون ارتباط</td>
                    <td>
                        <a href="/aids/1">عرض</a>
                        <a href="/aids/1/edit">تعديل</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
