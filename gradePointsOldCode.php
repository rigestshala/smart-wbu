<section id="personnel-lecturer-grades-get" class="widget-container clearfix">
            <div class="widget">
                <header>
                    <h2><?=$_rd['course']['course_code']; ?> - <?=$_rd['course']['section_order']; ?> / <?=$_rd['course']['course_name']; ?> - <?=$_rd['exam']['exam_order'] . '. ' . $_rd['exam']['exam_type_text'];?>

                    <? if ($_rd['course']['is_finalized']==false) : ?>
                    <a href="javascript:void(0);" class="form-save-btn-grid"></a>
                    <? endif; ?>
                    <a href="/lecturer_courses?action=grades&course_id=<?=$course_id; ?>&method=print_list_points&exam_id=<?=$exam_id; ?>" class="file-exam-points-btn-grid" target="_blank"></a></h2>
                </header>
                <div class="content without-photo">
                    <form action="lecturer_courses?action=grades&course_id=<?=$course_id; ?>&method=save&exam_id=<?=$exam_id; ?>" method="post" id="generic-grid-form">
                    <table class="data-grid">
                        <thead>
                        <tr>
                            <th width="10%">No.</th>
                            <th width="10%">Photo</th>
                            <th width="15%">Student No</th>
                            <th width="25%">Student Name</th>
                            <th width="15%">Course Status</th>
                            <th width="25%">Grade Point / <?=$_rd['exam']['exam_over_point']; ?></th>
                        </tr>
                        </thead>
                        <? foreach($_rd['exam']['students'] as $k=>$s) : ?>
                        <tr>
                            <td><?=$k+1; ?></td>
                            <td><img src="/content/photos/students/thumb/<?=$s['student_photo']; ?>" <? if ($s['student_photo']!='nophoto.png') : ?>class="preview"<? endif; ?> width="40"/></td>
                            <td><a href="/lecturer_courses?action=students&course_id=<?=$course_id; ?>&method=detail&student_id=<?=$s['student_id']; ?>"><?=$s['student_no']; ?></a></td>
                            <td><?=$s['student_fullname']; ?></td>
                            <td>
                                <? if ($s['course_status']['is_repeat']==true && $s['course_status']['attended']==true) : ?>Repeat<? elseif ($s['course_status']['is_repeat']==true && $s['course_status']['attended']==false) : ?>Repeat (NA)<? else : ?>Normal<? endif; ?>
                            </td>
                            <td>
                                <? if ($_rd['exam']['exam_type']==6 && $s['attendance']['percent']<$s['attendance_percent_required'] && $s['course_status']['is_repeat']==false && $s['course_is_thesis']==false) : ?>
                                    <span class="error">NA</span><br/><em>(Attendance : <?=$s['attendance']['percent']; ?> %)</em>
                                    <input type="hidden" name="student_<?=$s['student_id']; ?>" value="-1" class="dn"/>
                                <? elseif ($_rd['exam']['exam_type']==6 && $s['attendance']['percent']<$s['attendance_percent_required'] && $s['course_status']['is_repeat']==true && $s['course_status']['attended']==false && $s['course_is_thesis']==false) : ?>
                                    <span class="error">NA</span><br/><em>(Attendance : <?=$s['attendance']['percent']; ?> %<br/>Previous grade was NA)</em>
                                    <input type="hidden" name="student_<?=$s['student_id']; ?>" value="-1" class="dn"/>
                                <? elseif ( $_rd['exam']['exam_type']==6 && ( $s['info']['finance_status'] == 'Not OK' || (strtotime($s['info']['finance_update_date']) > strtotime($_rd['exam']['exam_date']) ))) : ?>
                                    <? if(in_array(strtolower($_rd["course"]["course_code"]), unserialize(THESIS_COURSES))): ?>
                                        <span class="error">P</span><br/><em></em>
                                        <input type="hidden" name="student_<?=$s['student_id']; ?>" value="P" class="dn"/>
                                    <? else:?>
                                        <span class="error">NA</span><br/><em></em>
				                        <input type="hidden" name="student_<?=$s['student_id']; ?>" value="-1" class="dn"/>
                                    <? endif; ?>
                                <? else : ?>
                                <select name="student_<?=$s['student_id']; ?>">
                                    <option value="-2">Select</option>
                                    <option value="-1" <? if ($s['grade']['student_attended']==0 && isset($s['grade']['student_attended'])) : ?>selected="selected"<? endif; ?>>NA</option>
                                    <? if ( $s['course_is_thesis']==true) : ?>
                                    <option value="I" <? if ($s['grade']['grade_type']==2 && $s['grade']['grade_letter']=='I') : ?>selected="selected"<? endif; ?>>I</option>
                                    <option value="P" <? if ($s['grade']['grade_type']==2 && $s['grade']['grade_letter']=='P') : ?>selected="selected"<? endif; ?>>P</option>
                                    <? endif; ?>
                                    <? for($i=$_rd['exam']['exam_over_point'];$i>=0;$i--) : ?>
                                    <option value="<?=$i; ?>" <? if ($s['grade']['student_attended']==1 && $s['grade']['grade_point']==$i && $s['grade']['grade_type']!=2) : ?>selected="selected"<? endif; ?>><?=$i; ?></option>
                                    <? endfor; ?>
                                </select>
                                / <?=$_rd['exam']['exam_over_point']; ?>

                                <? endif; ?>
                            </td>

                        </tr>
                        <? endforeach; ?>
                    </table>
                    </form>
                </div>
            </div>
        </section>