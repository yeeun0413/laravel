const init = () => {
    chartView.init();
    goodsView.init();
    edit.init();
    events();
}

const chartView = {
    async init() {
        this.json = (await $.get('./resource/visitors.json')).data;
        this.axis = 'y';

        this.tab();
        this.chart();
        this.table();
    },
    tab() {
        $('.tabs').html(this.json.map(({name}, i) => `<div class="tab ${!i ? 'active' : ''}">${name}</div>`).join(''))
    },
    chart() {
        const data = this.json.find(({name}) => name === $('.tab.active').text()).visitors
            .find(({day}) => day === $('.day.active').text()).visitor;
        console.log(this.axis);
        if (this.axis === 'y') {
            $('.y-axis').html(Array.from({length: 11}).map((_, i, arr) =>
                `<div class="text" style="top: ${i / (arr.length - 1) * 470}px">${((arr.length - 1) - i) * 50}</div>`
            ))
            $('.x-axis , .chart-box').empty();

            Object.keys(data).map((d, i, arr) => {
                const num = i / (arr.length - 1) * (615 - 300) + 150;
                $('.x-axis').append(`<div class="text" style="left: ${num}px">${d}</div>`);
                const graph = $(`<div class="graph" style="left: ${num}px;bottom:0;width: 70px;transform: translate(-50%, 0)"></div>`);
                $('.chart-box').append(graph);
                graph.animate({
                    height: data[d] / 500 * 100 + '%'
                }, 500);
            })
        } else {
            $('.x-axis').html(Array.from({length: 11}).map((_, i, arr) =>
                `<div class="text" style="left: ${i / (arr.length - 1) * 615}px">${i * 50}</div>`
            ))
            $('.y-axis , .chart-box').empty();

            Object.keys(data).map((d, i, arr) => {
                const num = i / (arr.length - 1) * (470 - 300) + 150;
                $('.y-axis').append(`<div class="text" style="top: ${num}px">${d}</div>`);
                const graph = $(`<div class="graph" style="left: 0;top: ${num}px;height: 70px;transform: translate(0, -50%);"></div>`);
                $('.chart-box').append(graph);
                graph.animate({
                    width: data[d] / 500 * 100 + '%',
                }, 500);
            })
        }

    },
    table() {
        const thisTab = $('.tabs .active').text();
        const date = $('.days .active').text();
        const data = this.json.find((e) => e.name === thisTab).visitors.find((e) => e.day === date).visitor;

        const table = $(`
        <table class="table table-bordered my-4 position-absolute" style="width: 400px;opacity: 0;">
                    <tr>
                        <th>시간대</th>
                        <th>방문자 수</th>
                    </tr>
                    ${Object.keys(data).map(d => `<tr><td>${d}</td><td>${data[d]}</td></tr>`).join('')}
                </table>
        `);

        $('.chart-table').html(table);

        table.animate({
            top: 0,
            opacity:1
        },500)
    }
}

const goodsView = {
    async init() {
        this.data = (await $.get('./resource/goods.json')).data;
        this.best = this.data.sort((a, b) => b.sale - a.sale).slice(0, 3).map(({idx}) => idx);

        this.groups();
        this.goods();
    },
    groups() {
        const group = [...new Set(this.data.map(({group}) => group))];
        $('.group').append(group.map(g => ` <option>${g}</option>`).join(''));
    },
    goods() {
        const item = $('.item.active').data('type');
        const sort = $('.sort.active').data('type') === 'asc';
        const data = this.data.sort((a, b) => sort ?
            Number(String(a[item]).replace(',', '')) - Number(String(b[item]).replace(',', '')) :
            Number(String(b[item]).replace(',', '')) - Number(String(a[item]).replace(',', '')))
            .filter(({group}) => $('.group').val() === group ||  $('.group').val() === '전체');
        $('.goods').html(data.map(
            ({idx, img, sale, title, price, group})=> `
                <div class="card" style="width: 256px;">
                    <div class="d-flex p-2 justify-content-end"
                         style="background: url(../../resource/${img}) center/cover; aspect-ratio: 4/3">
                        <div>
                            ${this.best.includes(idx) ? `<div class="badge bg-danger">BEST</div>` : ''}
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">${idx}.  ${title}</h5>
                        <p class="card-text">
                            가격 : ${price}<br>
                            그룹 : ${group}<br>
                            판매량 : ${sale}
                        </p>
                    </div>
                </div>
            `).join(''))
    }
}

const events = () => {
    $(document)
        .on('click', '.view', ({target}) => {
            chartView.axis = $(target).data('axis');
            $('.view').removeClass('active').eq($(target).index()).addClass('active');
            chartView.chart();
            chartView.table();
        })
        .on('click', '.tab', ({target}) => {
            $('.tab').removeClass('active').eq($(target).index()).addClass('active');
            chartView.chart();
            chartView.table();
        })
        .on('click', '.day', ({target}) => {
            $('.day').removeClass('active').eq($(target).index()).addClass('active');
            chartView.chart();
            chartView.table();
        })

        .on('click', '.item', event.item)
        .on('click', '.sort', event.sort)
        .on('click', '.group', event.group)

        .on('click', '.reset', edit.reset)
        .on('click', '.add', edit.add)
        .on('click', '.delete', edit.delete)
        .on('click', '.download', edit.download)
        .on('click', '.textbox', edit.textbox)
        .on('click', '.tbmr', edit.tbmr)

        .on('mousedown', '#edit-canvas', edit.down)
        .on('mousemove', '#edit-canvas', edit.move)
        .on('mouseleave mouseup', '#edit-canvas', edit.out)

        .on('keydown', edit.keyDown)
        .on('keyup', edit.keyUp)
}
const event = {
    item(e) {
        $('.item').removeClass('active').eq($(e.target).index()).addClass('active');
        goodsView.goods();
    },
    sort(e) {
        $('.sort').removeClass('active').eq($(e.target).index()).addClass('active');
        goodsView.goods();
    },
    group() {
        goodsView.goods();
    }
}

const createImage = (src) => new Promise((resolve) => {
    const img = $(`<img src="${src}">`)[0];
    img.onload = () => resolve(img);
})

const edit = {
    init() {
        this.canvas = $('#edit-canvas')[0];
        this.ctx = this.canvas.getContext('2d');
        this.ctx.textAlign = 'start';
        this.ctx.textBaseline = 'top';
        this.ctx.font = '15px Arial';
        this.texts = [];
    },
    rotateCanvas(canvas, max) {
        let rc = canvas;
        for (let num = 1; num <= max; num++) {
            const c = $(`<canvas width="${rc.height}" height="${rc.width}">`)[0];
            const ctx = c.getContext('2d');
            ctx.rotate(90 * Math.PI / 180);
            ctx.drawImage(rc, 0, -rc.height);
            rc = c;
        }
        return rc;
    },
    view() {
        this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
        this.ctx.fillStyle = 'white';
        this.ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);
        if (this.image) {
            const {img, x, y, w, h} = this.image;
            this.ctx.drawImage(img, x, y, w, h);
        }
        if (this.texts.length) {
            this.texts.map(({text, x, y, canvas, rotate}, i, arr) => {
                const c = this.rotateCanvas(canvas, rotate / 90);
                const path = new Path2D();
                if (rotate === 0) {
                    this.ctx.drawImage(c, x, y, c.width, c.height);
                    path.rect(x, y, c.width, c.height);
                }
                if (rotate === 90) {
                    this.ctx.drawImage(c, x, y, -c.width, c.height);
                    path.rect(x, y, -c.width, c.height);
                }
                if (rotate === 180) {
                    this.ctx.drawImage(c, x, y, -c.width, -c.height);
                    path.rect(x, y, -c.width, -c.height);
                }
                if (rotate === 270) {
                    this.ctx.drawImage(c, x, y, c.width, -c.height);
                    path.rect(x, y, c.width, -c.height);
                }
                arr[i].path = path;
                if (edit.id === i) {
                    edit.ctx.strokeStyle = '#0565f5';
                    edit.ctx.stroke(path);
                }
            })
        }
    },
    reset() {
        edit.texts = [];
        edit.view();
    },
    add() {
        const file = $('<input type="file">')[0];
        file.click();

        file.onchange = async (e) => {
            const file = e.target.files[0];
            const img = await createImage(URL.createObjectURL(file));
            const {width: iw, height: ih} = img;
            const w = iw > ih ? 400 : 400 / ih * iw;
            const h = ih > iw ? 400 : 400 / iw * ih;
            const x = edit.canvas.width / 2 - w / 2;
            const y = edit.canvas.height / 2 - h / 2;

            edit.image = {img, file, x, y, w, h};
            edit.view();
        }
    },
    delete() {
        edit.image = null;
        edit.view();
    },
    download() {
        if (!edit.image) return alert('사진을 먼저 업로드해주세요!');
        $(`<a href="${edit.canvas.toDataURL()}" download="${edit.image.file.name}">`)[0].click();
    },
    textbox() {
        const text = prompt('텍스트를 입력해주세요.');
        if (!text) return alert('글상자 내용을 입력해주세요!')
        const canvas = $('<canvas>')[0];
        const ctx = canvas.getContext('2d');
        const w = ctx.measureText(text).width;
        const h = parseInt(ctx.font);
        canvas.width = w;
        canvas.height = h;
        ctx.textBaseline = 'top';
        ctx.fillText(text, 0, 0);
        edit.texts.push({x: edit.canvas.width/2, y: edit.canvas.height/2, w, h, rotate: 0, canvas});
        edit.view();
    },
    // text box move rotate
    tbmr({target}) {
        edit.isTbmr = !edit.isTbmr;
        $(target).toggleClass('active');
    },

    down({offsetX: mx, offsetY: my}) {
        if (edit.isTbmr) {
            edit.id = edit.texts.findLastIndex(({path}) => edit.ctx.isPointInPath(path, mx, my));
            edit.isDown = edit.id >= 0;
            edit.view();
            if (!edit.isDown) return;
            edit.dx = mx - edit.texts[edit.id].x;
            edit.dy = my - edit.texts[edit.id].y;
        }
    },

    move({offsetX: mx, offsetY: my}) {
        if (!edit.isDown) return;
        edit.texts[edit.id].x = mx - edit.dx;
        edit.texts[edit.id].y = my - edit.dy;
        edit.view();
    },

    out() {
        edit.isDown = false;
    },

    keyDown(e) {
        const {key} = e;
        if (!edit.texts.length || !edit.isTbmr) return;

        if (key === 'Control') edit.isCtrl = true;

        if (key === 'ArrowRight' && edit.isCtrl && edit.id >= 0) {
            edit.texts[edit.id].rotate = (edit.texts[edit.id].rotate + 90) % 360;
            return edit.view();
        }

        if (['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown'].includes(key) && edit.texts.length) {
            e.preventDefault();
            edit.texts[edit.id].x += key === 'ArrowLeft' ? -1 : key === 'ArrowRight' ? 1 : 0;
            edit.texts[edit.id].y += key === 'ArrowUp' ? -1 : key === 'ArrowDown' ? 1 : 0;
            edit.view();
        }
    },

    keyUp({key}) {
        if (key === 'Control') edit.isCtrl = false;
    }
}

$(() => init())