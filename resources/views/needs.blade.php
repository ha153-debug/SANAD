@extends('layouts.app')

@section('title', 'إدارة الاحتياجات')

@section('content')
    <div class="page-header">
        <h1>إدارة الاحتياجات</h1>
        <a class="button" href="/needs/create">+ إضافة احتياج</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>الرقم</th>
                    <th>رقم اليتيم</th>
                    <th>النوع</th>
                    <th>الوصف</th>
                    <th>الأولوية</th>
                    <th>الحالة</th>
                    <th>تاريخ التبليغ</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>1</td>
                    <td>تعليمي</td>
                    <td>قرطاسية مدرسية</td>
                    <td>عالية</td>
                    <td>مفتوح</td>
                    <td>2026-01-01</td>
                    <td>
                        <a href="/needs/1">عرض</a>
                        <a href="/needs/1/edit">تعديل</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
