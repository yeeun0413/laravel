@extends('layout')
@section('contents')

<main id="visual" style="margin-bottom: 200px">
    <div class="visual-1">
        <div class="img-wrapper">
            <div class="img1"></div>
            <div class="img2"></div>
        </div>
        <div class="container">
            <div>
                <div class="number">01</div>
                <div class="visual-title my-2">
THE <span>PLATE</span> <br> STEP UP TO
</div>
            </div>
            <div class="visual-subtitle">
No limits amazing skills baseball park!
            </div>
            <div style="padding-top: 70px">
                <a href="#"
                   class="btn btn-warning link-btn"
                   style="width: 140px;height: 50px;">Lead More</a>
            </div>
        </div>
    </div>
    <div class="visual-2">
        <div class="img-wrapper">
            <div class="img1"></div>
            <div class="img2"></div>
        </div>
        <div class="container">
            <div>
                <div class="number">01</div>
                <div class="visual-title my-2">
DIG <span>DEEP</span> <br> FIND WIN
</div>
            </div>
            <div class="visual-subtitle">
스킬스 베이스볼 파크에 오신것을 환영합니다.
            </div>
            <div style="padding-top: 70px">
                <a href="#"
                   class="btn btn-warning link-btn"
                   style="width: 140px;height: 50px;">Lead More</a>
            </div>
        </div>
    </div>
    <div class="visual-3">
        <div class="img-wrapper">
            <div class="img1"></div>
            <div class="img2"></div>
        </div>
        <div class="container">
            <div>
                <div class="number">01</div>
                <div class="visual-title my-2">
HIT HARD <br> RUN <span>FAST</span>
                </div>
            </div>
            <div class="visual-subtitle">
New Champion, New Challenge, Skills Baseball Park
</div>
            <div style="padding-top: 70px">
                <a href="#"
                   class="btn btn-warning link-btn"
                   style="width: 140px;height: 50px;">Lead More</a>
            </div>
        </div>
    </div>
    <div class="visual-4">
        <div class="img-wrapper">
            <div class="img1"></div>
            <div class="img2"></div>
        </div>
        <div class="container">
            <div>
                <div class="number">01</div>
                <div class="visual-title my-2">
                    <span>RISE</span> UP <br> SUCCEED
                </div>
            </div>
            <div class="visual-subtitle">
스킬스베이스볼 파크를 응원해주시는 모든 분께 감사드립니다.
            </div>
            <div style="padding-top: 70px">
                <a href="#"
                   class="btn btn-warning link-btn"
                   style="width: 140px;height: 50px;">Lead More</a>
            </div>
        </div>
    </div>
</main>

<section id="information" style="margin-bottom: 200px">
    <div class="bg d-flex align-items-center">
        <div class="img"></div>
        <div class="graphic"></div>
    </div>
    <div class="container">
        <div class="item">
            <div class="number2">02</div>
            <div class="main-title mb-3 ">SKILLS <br> <span>BASEBALL</span> PARK</div>
            <div class="sub-title1 mb-4" style="line-height: 130%">야구를 사랑하며 즐기는 생활체육인들이 모이는 곳 <br>
                다양한 즐거움과 감동을 선사하는 곳
</div>
            <div class="sub-title2" style="color: gray; line-height: 130%">Skills baseball park는 시민들의 복리증진을 위하여
                설치되었으며,<br>
시민들의 건강 및 복지향상과 시민들에게 편리한 시설물 이용을 <br> 위한 야구장입니다.
            </div>
            <div>
                <a href="./sub01.html" class="btn btn-warning link-btn"
                   style="width: 130px;height: 45px;margin-top: 40px">View Page</a>
            </div>
        </div>
    </div>
</section>

<section id="schedule" style="margin-bottom: 200px">
    <div class="graphic"></div>

    <input type="checkbox" id="game" hidden="hidden">
    <div class="schedule-modal">
        <div class="modal-bg"></div>
        <div class="modal-body">
            <label for="game"><i class="fa-solid fa-close"></i></label>
            <div class="d-flex justify-content-center fs-3 fw-bold" style="font-family: 'Malgun Gothic',sans-serif">
    Game Schedule
</div>
            <div class="d-flex justify-content-center">
                <div class="img"></div>
            </div>
            <div class="d-flex justify-content-center fs-5">아직 게임이 없습니다.</div>
        </div>
    </div>
    <div class="container" style="position: relative">
        <div class="number2">03</div>
        <div class="main-title my-2"> GAME <span>SCHEDULE</span></div>
        <div style="padding-top: 100px">
            <div class="mb-4 fs-2 fw-bold" style="font-family: '맑은 고딕', serif"> April' 2024</div>
            <div class="d-flex flex-wrap days text-center">
                <div class="day-a">SUN</div>
                <div class="day-a">MUN</div>
                <div class="day-a">TUE</div>
                <div class="day-a">WEN</div>
                <div class="day-a">THU</div>
                <div class="day-a">FRI</div>
                <div class="day-a">SAT</div>

                <div class="day-b"></div>
                <div class="day-b"><label for="game">1</label></div>
                <div class="day-b now">2</div>
                <div class="day-b"><label for="game">3</label></div>
                <div class="day-b"><label for="game">4</label></div>
                <div class="day-b active">5</div>
                <div class="day-b"><label for="game">6</label></div>

                <div class="day-b"><label for="game">7</label></div>
                <div class="day-b"><label for="game">8</label></div>
                <div class="day-b"><label for="game">9</label></div>
                <div class="day-b active">10</div>
                <div class="day-b"><label for="game">11</label></div>
                <div class="day-b"><label for="game">12</label></div>
                <div class="day-b"><label for="game">13</label></div>

                <div class="day-b"><label for="game">14</label></div>
                <div class="day-b"><label for="game">15</label></div>
                <div class="day-b"><label for="game">16</label></div>
                <div class="day-b active">17</div>
                <div class="day-b active">18</div>
                <div class="day-b"><label for="game">19</label></div>
                <div class="day-b"><label for="game">20</label></div>

                <div class="day-b"><label for="game">21</label></div>
                <div class="day-b"><label for="game">22</label></div>
                <div class="day-b"><label for="game">23</label></div>
                <div class="day-b"><label for="game">24</label></div>
                <div class="day-b"><label for="game">25</label></div>
                <div class="day-b"><label for="game">26</label></div>
                <div class="day-b"><label for="game">27</label></div>

                <div class="day-b active">28</div>
                <div class="day-b"><label for="game">29</label></div>
                <div class="day-b"><label for="game">30</label></div>
            </div>
        </div>
        <div class="bg">
            <div class="img">
                <div class="status">
                    <div class="date">TUE, 02</div>
                    <div class="d-flex align-items-center">
                        <div class="web-logo"></div>
                        <div class="vs d-flex gap-2">5 vs
                            <div style="opacity: .6"> 4</div>
                        </div>
                        <div class="design-logo"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--랭킹 영역-->
<section id="ranking" style="margin-bottom: 200px">
    <div class="bg">
        <div class="graphic1"></div>
        <div class="graphic2"></div>
        <div class="graphic3"></div>
    </div>
    <div class="container">
        <div class="number2">04</div>
        <div class="main-title my-2">RANKING</div>
    </div>
    <div class="d-flex justify-content-center">
        <div class="container">
            <div class="d-flex justify-content-center">
                <div class="rank-box">
                    <!--라벨링을 활용하여 개발 하였음.-->
                    <input type="radio" name="league" id="l-1" hidden="hidden" checked>
                    <input type="radio" name="league" id="l-2" hidden="hidden">
                    <input type="radio" name="league" id="l-3" hidden="hidden">

                    <input type="radio" name="type" id="r-1" hidden="hidden" checked>
                    <input type="radio" name="type" id="r-2" hidden="hidden">
                    <div class="leagues d-flex justify-content-center align-items-center">
                        <label for="l-1">나이트리그</label>
                        <label for="l-2">주말리그</label>
                        <label for="l-3">새벽리그</label>
                    </div>
                    <div class="d-flex justify-content-center" style="width: 650px;height: 60px;">
                        <div class="types d-flex justify-content-between align-items-center">
                            <label for="r-1">투수</label>
                            <label for="r-2">타자</label>
                        </div>
                    </div>
                    <div class="rankings">
                        <div class="ranking">
                            <div class=" d-flex flex-wrap">
                                <div class="d-flex justify-content-between w-100">
                                    <div class="rank2">
                                        <div class="rank-bg"></div>
                                        나이투
                                    </div>
                                    <div class="rank1">
                                        <div class="rank-bg"></div>
                                        나일투
                                    </div>
                                    <div class="rank3">
                                        <div class="rank-bg"></div>
                                        나삼투
                                    </div>
                                </div>
                                <div class="rank-remain d-flex flex-wrap">
                                    <div>4 나사투</div>
                                    <div>5 나오투</div>
                                    <div>6 나육투</div>
                                    <div>7 나칠투</div>
                                </div>
                            </div>
                        </div>
                        <div class="ranking">
                            <div class=" d-flex flex-wrap">
                                <div class="d-flex justify-content-between w-100">
                                    <div class="rank2">
                                        <div class="rank-bg"></div>
                                        주이투
                                    </div>
                                    <div class="rank1">
                                        <div class="rank-bg"></div>
                                        주일투
                                    </div>
                                    <div class="rank3">
                                        <div class="rank-bg"></div>
                                        주삼투
                                    </div>
                                </div>
                                <div class="rank-remain d-flex flex-wrap">
                                    <div>4 주사투</div>
                                    <div>5 주오투</div>
                                    <div>6 주육투</div>
                                    <div>7 주칠투</div>
                                </div>
                            </div>
                        </div>
                        <div class="ranking">
                            <div class=" d-flex flex-wrap">
                                <div class="d-flex justify-content-between w-100">
                                    <div class="rank2">
                                        <div class="rank-bg"></div>
                                        새이투
                                    </div>
                                    <div class="rank1">
                                        <div class="rank-bg"></div>
                                        새일투
                                    </div>
                                    <div class="rank3">
                                        <div class="rank-bg"></div>
                                        새삼투
                                    </div>
                                </div>
                                <div class="rank-remain d-flex flex-wrap">
                                    <div>4 새사투</div>
                                    <div>5 새오투</div>
                                    <div>6 새육투</div>
                                    <div>7 새칠투</div>
                                </div>
                            </div>
                        </div>
                        <div class="ranking">
                            <div class=" d-flex flex-wrap">
                                <div class="d-flex justify-content-between w-100">
                                    <div class="rank2">
                                        <div class="rank-bg"></div>
                                        나이타
                                    </div>
                                    <div class="rank1">
                                        <div class="rank-bg"></div>
                                        나일타
                                    </div>
                                    <div class="rank3">
                                        <div class="rank-bg"></div>
                                        나삼타
                                    </div>
                                </div>
                                <div class="rank-remain d-flex flex-wrap">
                                    <div>4 나사타</div>
                                    <div>5 나오타</div>
                                    <div>6 나육타</div>
                                    <div>7 나칠타</div>
                                </div>
                            </div>
                        </div>
                        <div class="ranking">
                            <div class=" d-flex flex-wrap">
                                <div class="d-flex justify-content-between w-100">
                                    <div class="rank2">
                                        <div class="rank-bg"></div>
                                        주이타
                                    </div>
                                    <div class="rank1">
                                        <div class="rank-bg"></div>
                                        주일타
                                    </div>
                                    <div class="rank3">
                                        <div class="rank-bg"></div>
                                        주삼타
                                    </div>
                                </div>
                                <div class="rank-remain d-flex flex-wrap">
                                    <div>4 주사타</div>
                                    <div>5 주오타</div>
                                    <div>6 주육타</div>
                                    <div>7 주칠타</div>
                                </div>
                            </div>
                        </div>
                        <div class="ranking">
                            <div class=" d-flex flex-wrap">
                                <div class="d-flex justify-content-between w-100">
                                    <div class="rank2">
                                        <div class="rank-bg"></div>
                                        새이타
                                    </div>
                                    <div class="rank1">
                                        <div class="rank-bg"></div>
                                        새일타
                                    </div>
                                    <div class="rank3">
                                        <div class="rank-bg"></div>
                                        새삼타
                                    </div>
                                </div>
                                <div class="rank-remain d-flex flex-wrap">
                                    <div>4 새사타</div>
                                    <div>5 새오타</div>
                                    <div>6 새육타</div>
                                    <div>7 새칠타</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="container">
                    <div class="accordions">
                        <div class="top-title d-flex gap-3" style="width: 400px">
                            <i class="fa-solid fa-award d-flex align-items-center"
                               style="font-size: 40px;color: #FFBC00"></i>
                            top 5
                        </div>
                        <input type="radio" id="a-1" name="a" hidden="hidden">
                        <input type="radio" id="a-2" name="a" hidden="hidden">
                        <input type="radio" id="a-3" name="a" hidden="hidden">
                        <input type="radio" id="a-4" name="a" hidden="hidden">
                        <input type="radio" id="a-5" name="a" hidden="hidden">
                        <input type="radio" id="a-6" name="a" hidden="hidden">
                        <div class="as d-flex flex-column">
                            <label for="a-1" class="a">
                                <div class="menu">타율</div>
                                <div class="a-remain d-flex flex-wrap align-items-center">
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>1</div>
                                        <div>일타율</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>2</div>
                                        <div>이타율</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>3</div>
                                        <div>삼타율</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>4</div>
                                        <div>사타율</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>5</div>
                                        <div>오타율</div>
                                    </div>
                                </div>
                            </label>
                            <label for="a-2" class="a">
                                <div class="menu">홈런</div>
                                <div class="a-remain d-flex flex-wrap align-items-center">
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>1</div>
                                        <div>일홈런</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>2</div>
                                        <div>이홈런</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>3</div>
                                        <div>삼홈런</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>4</div>
                                        <div>사홈런</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>5</div>
                                        <div>오홈런</div>
                                    </div>
                                </div>
                            </label>
                            <label for="a-3" class="a">
                                <div class="menu">다승</div>
                                <div class="a-remain d-flex flex-wrap align-items-center">
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>1</div>
                                        <div>일다승</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>2</div>
                                        <div>이다승</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>3</div>
                                        <div>삼다승</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>4</div>
                                        <div>사다승</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>5</div>
                                        <div>오다승</div>
                                    </div>
                                </div>
                            </label>
                            <label for="a-4" class="a">
                                <div class="menu">평균자책</div>
                                <div class="a-remain d-flex flex-wrap align-items-center">
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>1</div>
                                        <div>일평자</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>2</div>
                                        <div>이평자</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>3</div>
                                        <div>삼평자</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>4</div>
                                        <div>사평자</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>5</div>
                                        <div>오평자</div>
                                    </div>
                                </div>
                            </label>
                            <label for="a-5" class="a">
                                <div class="menu">탈삼진</div>
                                <div class="a-remain d-flex flex-wrap align-items-center">
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>1</div>
                                        <div>일삼진</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>2</div>
                                        <div>이삼진</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>3</div>
                                        <div>삼삼진</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>4</div>
                                        <div>사삼진</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>5</div>
                                        <div>오삼진</div>
                                    </div>
                                </div>
                            </label>
                            <label for="a-6" class="a">
                                <div class="menu">세이브</div>
                                <div class="a-remain d-flex flex-wrap align-items-center">
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>1</div>
                                        <div>일세이</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>2</div>
                                        <div>이세이</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>3</div>
                                        <div>삼세이</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>4</div>
                                        <div>사세이</div>
                                    </div>
                                    <div class="d-flex justify-content-between" style="width: 200px; padding: 10px">
                                        <div>5</div>
                                        <div>오세이</div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="gallery" style="margin-bottom: 200px">
    <div class="graphic"></div>
    <div class="container">
        <div class="number">05</div>
        <div class="main-title">GALLERY</div>
    </div>
    <input type="radio" id="g-3" name="g" hidden="hidden" checked>
    <input type="radio" id="g-4" name="g" hidden="hidden">
    <input type="radio" id="g-5" name="g" hidden="hidden">
    <input type="radio" id="g-6" name="g" hidden="hidden">
    <div class="wrapper container">
        <div class="button-area" style="padding-bottom: 30px">
            <div class="buttons d-flex gap-2">
                <div class="item">
                    <label for="g-4" class="button"><i
                            class="fa-solid fa-chevron-right fs-3 d-flex justify-content-center align-items-center"
                            style="width: 50px;height: 50px;"></i></label>
                    <div class="db"></div>
                </div>
            </div>
            <div class="buttons d-flex gap-2">
                <div class="item">
                    <label for="g-5" class="button"><i
                            class="fa-solid fa-chevron-right fs-3 d-flex justify-content-center align-items-center"
                            style="width: 50px;height: 50px;"></i></label>
                    <div class="db"></div>
                </div>
            </div>
            <div class="buttons d-flex gap-2">
                <div class="item">
                    <label for="g-4" class="button"><i
                            class="fa-solid fa-chevron-left fs-3 d-flex justify-content-center align-items-center"
                            style="width: 50px;height: 50px;"></i></label>
                    <div class="db"></div>
                </div>
                <div class="item">
                    <label for="g-6" class="button"><i
                            class="fa-solid fa-chevron-right fs-3 d-flex justify-content-center align-items-center"
                            style="width: 50px;height: 50px;"></i></label>
                    <div class="db"></div>
                </div>
            </div>
            <div class="buttons d-flex gap-2">
                <div class="item">
                    <label for="g-5" class="button"><i
                            class="fa-solid fa-chevron-left fs-3 d-flex justify-content-center align-items-center"
                            style="width: 50px;height: 50px;"></i></label>
                    <div class="db"></div>
                </div>
            </div>
        </div>

    </div>
    <div class="slide-area">
        <div class="slide">
            <div class="bg">
                <div class="w-100 h-100 flex-column">
                    <div class="num text-white d-flex justify-content-end">01</div>
                    <div class="more">
                        <a href="#" class="btn btn-warning rounded-pill link-btn"
                           style="width: 100px">More</a>
                    </div>
                </div>
            </div>
            <div class="bg">
                <div class="w-100 h-100 flex-column">
                    <div class="num text-white d-flex justify-content-end">02</div>
                    <div class="more">
                        <a href="#" class="btn btn-warning rounded-pill link-btn"
                           style="width: 100px">More</a>
                    </div>
                </div>
            </div>
            <div class="bg">
                <div class="w-100 h-100 flex-column">
                    <div class="num text-white d-flex justify-content-end">03</div>
                    <div class="more">
                        <a href="#" class="btn btn-warning rounded-pill link-btn"
                           style="width: 100px">More</a>
                    </div>
                </div>
            </div>
            <div class="bg">
                <div class="w-100 h-100 flex-column">
                    <div class="num text-white d-flex justify-content-end">04</div>
                    <div class="more">
                        <a href="#" class="btn btn-warning rounded-pill link-btn"
                           style="width: 100px">More</a>
                    </div>
                </div>
            </div>
            <div class="bg">
                <div class="w-100 h-100 flex-column">
                    <div class="num text-white d-flex justify-content-end">05</div>
                    <div class="more">
                        <a href="#" class="btn btn-warning rounded-pill link-btn"
                           style="width: 100px">More</a>
                    </div>
                </div>
            </div>
            <div class="bg">
                <div class="w-100 h-100 flex-column">
                    <div class="num text-white d-flex justify-content-end">06</div>
                    <div class="more">
                        <a href="#" class="btn btn-warning rounded-pill link-btn"
                           style="width: 100px">More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="goods" style="margin-bottom: 200px">
    <div class="graphic1"></div>
    <div class="graphic2"></div>
    <div class="container">
        <div class="number2">06</div>
        <div class="main-title">GOODS</div>
    </div>
    <div class="container d-flex justify-content-center pt-5">
        <div class="d-flex flex-wrap" style="width: 1100px;height: 600px;">
            <div class="bg">
                <div class="item"></div>
                <div class="item"></div>
                <div class="item"></div>
                <div class="item"></div>
                <div class="item"></div>
                <div class="item"></div>
                <div class="item"></div>
                <div class="item"></div>
                <div class="item"></div>
                <div class="img"></div>
            </div>
            <div class="bg"></div>
            <div class="bg"></div>
            <div class="bg"></div>
        </div>
    </div>
</section>
