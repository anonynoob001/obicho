(self.webpackChunk_N_E = self.webpackChunk_N_E || []).push([
  [64],
  {
    9499: function (e, a, i) {
      (window.__NEXT_P = window.__NEXT_P || []).push([
        "/jogo-do-bicho",
        function () {
          return i(7335);
        },
      ]);
    },
    7335: function (e, a, i) {
      "use strict";
      i.r(a),
        i.d(a, {
          default: function () {
            return R;
          },
        });
      var n = i(5893),
        l = i(7294),
        r = i(2684),
        t = i(3092),
        s = i(1163),
        o = i(6154),
        d = i(7978),
        c = i(7973);
      i(2858);
      var m = i(2920);
      let h = (e) => {
          let { count: a } = e;
          return (0, n.jsx)("div", {
            className:
              "flex flex-col items-center justify-center text-6xl transition-transform duration-1000 transform scale-".concat(
                5 - a
              ),
            children: a,
          });
        },
        u = (e) => {
          let { bilhetes: a, games: i } = e;
          return (0, n.jsx)("div", {
            className: "flex flex-col items-center w-full",
            children: a.map((e, a) =>
              (0, n.jsxs)(
                "div",
                {
                  className:
                    "flex flex-row items-center p-3 my-2 w-full bg-gradient-to-r to-black hover:bg-gradient-to-r hover:from-green-500 transition-all duration-300",
                  children: [
                    (0, n.jsx)("div", {
                      className:
                        "flex-shrink-0 text-white text-lg font-bold p-1",
                      children: (0, n.jsxs)("p", { children: [a + 1, "\xb0"] }),
                    }),
                    (0, n.jsx)("div", {
                      className: "flex-grow flex justify-center items-center",
                      children: (0, n.jsx)("div", {
                        className: "flex flex-row",
                        children: e
                          .toString()
                          .split("")
                          .map((e, a) =>
                            (0, n.jsx)(
                              "div",
                              {
                                className:
                                  "ticketNumber text-white text-lg font-bold mx-1 p-1 hover:reflect",
                                children: e,
                              },
                              a
                            )
                          ),
                      }),
                    }),
                    (0, n.jsx)("div", {
                      className:
                        "flex-shrink-0 text-white text-lg font-bold p-1",
                      children: (0, n.jsx)("p", { children: i[a] }),
                    }),
                  ],
                },
                a
              )
            ),
          });
        },
        y = (e) => {
          let { bet: a } = e;
          return (0, n.jsxs)("div", {
            className: "w-5/5 bg-yellow-100 text-black mx-auto p-4 rounded-md",
            children: [
              (0, n.jsx)("p", {
                className: "font-bold text-center mb-4",
                children: "SpotBicho",
              }),
              (0, n.jsx)("span", {
                className: "block text-center font-bold mb-4 ".concat(
                  a.status.includes("Ganhou")
                    ? "text-green-500"
                    : a.status.includes("Aguardando")
                    ? "text-yellow-900"
                    : (a.status.includes("Cancelado"), "text-red-500")
                ),
                children: a.status,
              }),
              (0, n.jsxs)("div", {
                className: "flex justify-between mb-2",
                children: [
                  (0, n.jsx)("p", {
                    className: "font-semibold",
                    children: "Bilhete:",
                  }),
                  (0, n.jsx)("p", {
                    className: "font-semibold",
                    children: a.ticketNumber
                      ? a.ticketNumber.toString().slice(-6)
                      : "",
                  }),
                ],
              }),
              (0, n.jsxs)("div", {
                className: "flex justify-between mb-2",
                children: [
                  (0, n.jsx)("p", {
                    className: "font-semibold",
                    children: "Data:",
                  }),
                  (0, n.jsx)("p", {
                    className: "font-semibold m-0",
                    children: a.date,
                  }),
                ],
              }),
              (0, n.jsxs)("div", {
                className: "flex justify-between mb-2",
                children: [
                  (0, n.jsx)("p", {
                    className: "font-semibold",
                    children: "Loteria:",
                  }),
                  (0, n.jsx)("p", {
                    className: "font-semibold",
                    children:
                      "INSTANTANEA" === a.lottery
                        ? a.lottery
                        : ""
                            .concat((0, d.UE)(a.lottery.split(" - ")[0]), " - ")
                            .concat(a.lottery.split(" - ")[1], " - ")
                            .concat(a.lottery.split(" - ")[2]),
                  }),
                ],
              }),
              (0, n.jsx)("div", {
                className: "grid grid-cols-3 gap-2 mb-2 text-center",
                children:
                  a.result &&
                  (0, n.jsxs)(n.Fragment, {
                    children: [
                      (0, n.jsx)("p", {
                        className: "font-semibold",
                        children: a.result[0],
                      }),
                      (0, n.jsx)("p", {
                        className: "font-semibold",
                        children: a.result[1],
                      }),
                      (0, n.jsx)("p", {
                        className: "font-semibold",
                        children: a.result[2],
                      }),
                      (0, n.jsx)("p", {
                        className: "font-semibold",
                        children: a.result[3],
                      }),
                      (0, n.jsx)("p", {
                        className: "font-semibold",
                        children: a.result[4],
                      }),
                      (0, n.jsx)("p", {
                        className: "font-semibold",
                        children: a.result[5],
                      }),
                      (0, n.jsx)("p", {
                        className: "font-semibold",
                        children: a.result[6],
                      }),
                    ],
                  }),
              }),
              (0, n.jsx)("div", {
                className: "text-center mb-2",
                children: (0, n.jsx)("p", {
                  className: "font-semibold",
                  children: "Jogo Realizado",
                }),
              }),
              (0, n.jsxs)("div", {
                className: "flex justify-between mb-2",
                children: [
                  (0, n.jsx)("p", {
                    className: "font-semibold",
                    children: "Modalidade:",
                  }),
                  (0, n.jsx)("p", {
                    className: "font-semibold",
                    children: a.mode,
                  }),
                ],
              }),
              (0, n.jsxs)("div", {
                className: "flex justify-between mb-2",
                children: [
                  (0, n.jsx)("p", {
                    className: "font-semibold",
                    children: "Jogo:",
                  }),
                  (0, n.jsx)("p", {
                    className: "font-semibold",
                    children: a.bet,
                  }),
                ],
              }),
              (0, n.jsxs)("div", {
                className: "flex justify-between mb-2",
                children: [
                  (0, n.jsx)("p", {
                    className: "font-semibold",
                    children: "Pr\xeamio:",
                  }),
                  (0, n.jsx)("p", {
                    className: "font-semibold",
                    children: a.prize,
                  }),
                ],
              }),
              (0, n.jsx)("hr", { className: "my-2" }),
              (0, n.jsxs)("div", {
                className: "flex justify-between mb-2",
                children: [
                  (0, n.jsx)("p", {
                    className: "font-semibold",
                    children: "Total:",
                  }),
                  (0, n.jsxs)("p", {
                    className: "font-semibold",
                    children: ["R$ ", a.total],
                  }),
                ],
              }),
            ],
          });
        };
      var x = (e) => {
          let a,
            i,
            {
              isOpen: r,
              onClose: t,
              apiData: s,
              activeTabMain: o,
              setActiveTabMain: x,
            } = e,
            [b, g] = (0, l.useState)(-1),
            [p, M] = (0, l.useState)(!1),
            [C, A] = (0, l.useState)("resultado"),
            [N, j] = (0, l.useState)(!1);
          if (
            ((0, l.useEffect)(() => {
              r &&
                "aposta" === C &&
                m.Am.warn(
                  "Arraste \uD83D\uDC49 e visualize seus jogos! \uD83E\uDD73"
                );
            }, [r, C]),
            (0, l.useEffect)(() => {
              r && s && s.result && "historico" !== o
                ? "INSTANTANEA" === s.result.lottery
                  ? (M(!0), A("resultado"))
                  : (A("aposta"), M(!1), j(!0))
                : "historico" === o
                ? (A("aposta"), M(!1), j(!0))
                : (A("aposta"), M(!1), j(!1));
            }, [r, s, o]),
            (0, l.useEffect)(() => {
              document.body.style.overflow = r ? "hidden" : "auto";
            }, [r]),
            (0, l.useEffect)(() => {
              let e;
              let a = new Audio("/audio/countdown.mp3");
              return (
                (a.currentTime = 1),
                p &&
                  b > 0 &&
                  (a.play().catch((e) => {
                    e.name;
                  }),
                  (e = setTimeout(() => g(b - 1), 1e3))),
                () => {
                  clearTimeout(e), a.pause();
                }
              );
            }, [p, b]),
            (0, l.useEffect)(() => {
              g(3);
            }, [r]),
            (0, l.useEffect)(() => {
              0 === b && j(!0);
            }, [b]),
            !r)
          )
            return null;
          if (!s || !s.result || !s.result.result)
            return (
              console.log(s.result),
              console.error("Erro interno no sistema1."),
              null
            );
          try {
            (a = JSON.parse(s.result.result.bilhetes)),
              (i = JSON.parse(s.result.result.games));
          } catch (e) {
            return console.error("Erro interno no sistema2."), null;
          }
          let f = JSON.parse(s.result.result.acertos),
            v = JSON.parse(s.result.result.perdas),
            D = JSON.parse(s.result.result.pendentes),
            S = [
              ...f.map((e) => ({
                status: "Ganhou ".concat((0, d.az)(e.valorGanho)),
                ticketNumber: s.result._id,
                date: s.result.createdAt,
                lottery: s.result.lottery,
                result: a.map((e, a) => "".concat(a + 1, "\xb0 ").concat(e)),
                mode: s.result.modality,
                bet: e.bet,
                prize: s.result.result.selectedPremiums,
                total: s.result.value,
              })),
              ...v.map((e) => ({
                status: "Perdida",
                ticketNumber: s.result._id,
                date: s.result.createdAt,
                lottery: s.result.lottery,
                result: a.map((e, a) => "".concat(a + 1, "\xb0 ").concat(e)),
                mode: s.result.modality,
                bet: e.bet,
                prize: s.result.result.selectedPremiums,
                total: s.result.value,
              })),
              ...D.map((e) => ({
                status: "".concat(
                  s.result.cancelled ? "Cancelado" : "Aguardando resultados"
                ),
                ticketNumber: s.result._id,
                date: s.result.createdAt,
                lottery: s.result.lottery,
                mode: s.result.modality,
                bet: e.bet,
                prize: s.result.result.selectedPremiums,
                total: s.result.value,
              })),
            ];
          return (0, n.jsxs)(
            "div",
            {
              className:
                "fixed inset-0 flex items-center justify-center select-none z-50 w-full h-full",
              children: [
                (0, n.jsx)("div", {
                  className:
                    "absolute inset-0 bg-black opacity-50 w-full h-full",
                }),
                (0, n.jsxs)("div", {
                  className:
                    "relative bg-black p-6 rounded-none w-full h-full md:h-auto md:rounded-lg md:max-w-md md:overflow-y-auto",
                  children: [
                    (0, n.jsx)("button", {
                      className: "p-2",
                      onClick: t,
                      children: (0, n.jsx)("span", {
                        className: "text-xl font-bold text-green-500",
                        children: "\xd7",
                      }),
                    }),
                    p && b > 0
                      ? (0, n.jsx)(h, { count: b })
                      : N
                      ? (0, n.jsxs)(n.Fragment, {
                          children: [
                            (0, n.jsx)("div", {
                              children:
                                "resultado" === C
                                  ? (0, n.jsx)(u, { bilhetes: a, games: i })
                                  : (0, n.jsx)(n.Fragment, {
                                      children: (0, n.jsx)(c.tq, {
                                        spaceBetween: 50,
                                        slidesPerView: 1,
                                        children: S.map((e, a) =>
                                          (0, n.jsx)(
                                            c.o5,
                                            {
                                              className:
                                                "bg-black text-white p-6 rounded-lg",
                                              children: (0, n.jsx)(y, {
                                                bet: e,
                                              }),
                                            },
                                            a
                                          )
                                        ),
                                      }),
                                    }),
                            }),
                            (0, n.jsxs)("div", {
                              className:
                                "mt-4 flex justify-center items-center space-x-4",
                              children: [
                                "INSTANTANEA" === s.result.lottery &&
                                  (0, n.jsx)("div", {
                                    className: "font-semibold ".concat(
                                      "resultado" === C
                                        ? "text-green-500 border-b-2 border-green-500"
                                        : "text-white hover:text-green-500",
                                      " pb-1 cursor-pointer"
                                    ),
                                    onClick: () => A("resultado"),
                                    children: "Resultado",
                                  }),
                                (0, n.jsx)("div", {
                                  className: "font-semibold ".concat(
                                    "aposta" === C
                                      ? "text-green-500 border-b-2 border-green-500"
                                      : "text-white hover:text-green-500",
                                    " pb-1 cursor-pointer"
                                  ),
                                  onClick: () => {
                                    A("aposta");
                                  },
                                  children: "Aposta",
                                }),
                              ],
                            }),
                            (0, n.jsxs)("div", {
                              className:
                                "mt-5 flex justify-center items-center text-xs text-white",
                              children: [
                                "Para visualizar os bilhetes acesse",
                                " ",
                                (0, n.jsx)("span", {
                                  className:
                                    "text-green-500 underline ml-2 font-bold",
                                  onClick: () => {
                                    t(), x("historico"), window.scrollTo(0, 0);
                                  },
                                  children: "Hist\xf3rico",
                                }),
                              ],
                            }),
                          ],
                        })
                      : null,
                  ],
                }),
              ],
            },
            r
          );
        },
        b = i(9198),
        g = i.n(b),
        p = i(9081),
        M = i(7076),
        C = () => {
          let [e, a] = (0, l.useState)("RJ"),
            [i, r] = (0, l.useState)(new Date()),
            [t, s] = (0, l.useState)([]),
            c = async () => {
              let a = i || new Date(),
                n = a.getDate().toString().padStart(2, "0"),
                l = (a.getMonth() + 1).toString().padStart(2, "0"),
                r = a.getFullYear(),
                t = "".concat(n, "/").concat(l, "/").concat(r);
              try {
                let a = await o.Z.get(
                  "".concat(M.Z.apiUrl, "/api/games/jogodobicho/world-results"),
                  { params: { date: t, state: e } }
                );
                a.data && a.data[0] && a.data[0].lottery && s(a.data);
              } catch (e) {
                console.error(e);
              }
            },
            m = (e) => {
              if ("00" === String(e).padStart(4, "0").slice(-2)) return "25";
              let a = parseInt(String(e).padStart(4, "0").slice(-2));
              for (let e of d.yd) {
                let i = e.numbers;
                if (i.includes(a)) return e.group;
              }
              return null;
            };
          return (
            (0, l.useEffect)(() => {
              c();
            }, []),
            (0, n.jsxs)(n.Fragment, {
              children: [
                (0, n.jsx)("h1", {
                  className: "text-white font-bold text-base",
                  children: "Resultados do Jogo do Bicho",
                }),
                (0, n.jsx)("p", {
                  className: "text-white text-sm mb-4",
                  children:
                    "Acompanhe diariamente os principais resultados do Jogo do Bicho",
                }),
                (0, n.jsxs)("div", {
                  className: "flex flex-col md:flex-row md:space-x-4 mt-5",
                  children: [
                    (0, n.jsxs)("div", {
                      className: "mb-4 md:mb-0",
                      children: [
                        (0, n.jsx)("div", {
                          className: "mb-2",
                          children: (0, n.jsx)("label", {
                            className: "text-white text-sm",
                            children: "Escolha uma data:",
                          }),
                        }),
                        (0, n.jsx)(g(), {
                          selected: i,
                          onChange: (e) => r(e),
                          dateFormat: "EEEE, d 'de' MMMM 'de' yyyy",
                          locale: p.Z,
                          className:
                            "bg-black text-white px-4 py-2 w-72 rounded outline-none md:mr-10",
                        }),
                      ],
                    }),
                    (0, n.jsxs)("div", {
                      className: "mb-4",
                      children: [
                        (0, n.jsx)("div", {
                          className: "mb-2",
                          children: (0, n.jsx)("label", {
                            className: "text-white text-sm",
                            children: "Escolha um estado:",
                          }),
                        }),
                        (0, n.jsxs)("select", {
                          value: e,
                          onChange: (e) => {
                            a(e.target.value);
                          },
                          id: "lottery-form-result",
                          className:
                            "bg-black text-white px-4 py-2 rounded custom-select outline-none",
                          children: [
                            (0, n.jsx)("option", {
                              value: "RJ",
                              children: "Rio de Janeiro",
                            }),
                            (0, n.jsx)("option", {
                              value: "SP",
                              children: "S\xe3o Paulo",
                            }),
                            (0, n.jsx)("option", {
                              value: "GO",
                              children: "Goi\xe1s",
                            }),
                            (0, n.jsx)("option", {
                              value: "MG",
                              children: "Minas Gerais",
                            }),
                            (0, n.jsx)("option", {
                              value: "BA",
                              children: "Bahia",
                            }),
                            (0, n.jsx)("option", {
                              value: "PB",
                              children: "Para\xedba",
                            }),
                            (0, n.jsx)("option", {
                              value: "DF",
                              children: "Bras\xedlia",
                            }),
                            (0, n.jsx)("option", {
                              value: "CE",
                              children: "Cear\xe1",
                            }),
                          ],
                        }),
                      ],
                    }),
                  ],
                }),
                (0, n.jsx)("button", {
                  className: "bg-black text-white px-4 py-2 rounded",
                  onClick: c,
                  children: "Buscar resultados",
                }),
                (0, n.jsx)("div", {
                  className:
                    "flex flex-col md:grid md:grid-cols-2 mt-10 overflow-x-auto",
                  children: t.map((e, a) =>
                    (0, n.jsxs)(
                      "div",
                      {
                        className:
                          "flex flex-col items-start bg-black p-4 rounded-lg mb-4 w-full md:max-w-lg",
                        children: [
                          (0, n.jsxs)("h2", {
                            className: "text-white font-bold mb-4 text-sm",
                            children: [
                              e.date,
                              " | ",
                              e.lottery,
                              " - ",
                              (0, d.UE)(e.time),
                            ],
                          }),
                          e.empty
                            ? (0, n.jsx)("p", {
                                className: "text-white text-sm",
                                children:
                                  "Aguarde a divulga\xe7\xe3o do resultado.",
                              })
                            : (0, n.jsxs)("table", {
                                className:
                                  "min-w-full text-center text-white text-xs md:text-sm",
                                children: [
                                  (0, n.jsx)("thead", {
                                    children: (0, n.jsxs)("tr", {
                                      children: [
                                        (0, n.jsx)("th", {
                                          className:
                                            "py-2 px-2 md:px-5 text-sm",
                                          children: "Pr\xeamio",
                                        }),
                                        (0, n.jsx)("th", {
                                          className:
                                            "py-2 px-2 md:px-5 text-sm",
                                          children: "Milhar",
                                        }),
                                        (0, n.jsx)("th", {
                                          className:
                                            "py-2 px-2 md:px-5 text-sm",
                                          children: "Grupo",
                                        }),
                                        (0, n.jsx)("th", {
                                          className:
                                            "py-2 px-2 md:px-5 text-sm",
                                          children: "Bicho",
                                        }),
                                      ],
                                    }),
                                  }),
                                  (0, n.jsx)("tbody", {
                                    children: e.placement.map((e, a) => {
                                      let i = m(e),
                                        l = i ? d.yd[parseInt(i) - 1].name : "";
                                      return (0, n.jsxs)(
                                        "tr",
                                        {
                                          className:
                                            a % 2 == 0 ? "bg-green-950" : "",
                                          children: [
                                            (0, n.jsxs)("td", {
                                              className: "py-2 px-2 md:px-5",
                                              children: [
                                                a + 1,
                                                "\xb0 Pr\xeamio",
                                              ],
                                            }),
                                            (0, n.jsx)("td", {
                                              className: "py-2 px-2 md:px-5",
                                              children: e,
                                            }),
                                            (0, n.jsx)("td", {
                                              className: "py-2 px-2 md:px-5",
                                              children: i,
                                            }),
                                            (0, n.jsx)("td", {
                                              className: "py-2 px-2 md:px-5",
                                              children: l,
                                            }),
                                          ],
                                        },
                                        a
                                      );
                                    }),
                                  }),
                                ],
                              }),
                        ],
                      },
                      a
                    )
                  ),
                }),
              ],
            })
          );
        },
        A = (e) => {
          let { setIsModalOpen: a, setApiResult: i } = e,
            [r, t] = (0, l.useState)([]),
            [s, c] = (0, l.useState)(1),
            [m, h] = (0, l.useState)(null),
            u = (e) => {
              i({ result: e }), a(!0);
            },
            y = (e) =>
              "INSTANTANEA" === e ? "INSTANTANEA" : e.split(" - ")[1],
            x = (e) =>
              "INSTANTANEA" === e ? "--" : (0, d.UE)(e.split(" ")[0]),
            b = (e) => e.premiacao,
            g = async () => {
              try {
                let e = localStorage.getItem("token");
                if (!e) return console.error("Error get user token");
                let a = await o.Z.get(
                    ""
                      .concat(
                        M.Z.apiUrl,
                        "/api/games/jogodobicho/history?page="
                      )
                      .concat(s),
                    { headers: { "x-auth-token": e } }
                  ),
                  i = a.data;
                i.bets && t(i.bets);
              } catch (e) {
                console.error(e);
              }
            },
            p = (e) => {
              let a = JSON.parse(e.result.acertos).length,
                i = JSON.parse(e.result.perdas).length,
                n = e.result.pendentes
                  ? JSON.parse(e.result.pendentes).length
                  : 0;
              return e.value * (a + i + n);
            };
          return (
            (0, l.useEffect)(() => {
              g();
            }, [s]),
            (0, n.jsxs)(n.Fragment, {
              children: [
                (0, n.jsx)("h1", {
                  className: "text-white font-bold text-base",
                  children: "Minhas apostas",
                }),
                (0, n.jsx)("p", {
                  className: "text-white mb-4 text-sm",
                  children: "Confira o hist\xf3rico de todas as suas apostas",
                }),
                (0, n.jsx)("div", {
                  className:
                    "text-sm md:text-base font-bold text-white mb-6 text-center mt-5",
                  children: "Hist\xf3rico de apostas",
                }),
                (0, n.jsx)("div", {
                  className: "overflow-x-auto",
                  children: (0, n.jsxs)("table", {
                    className:
                      "w-full text-xs md:text-sm text-white border border-green-500 rounded",
                    children: [
                      (0, n.jsx)("thead", {
                        children: (0, n.jsxs)("tr", {
                          children: [
                            (0, n.jsx)("th", {
                              className:
                                "p-1 md:p-2 border-b border-green-500 text-center",
                              children: "Bilhete",
                            }),
                            (0, n.jsx)("th", {
                              className:
                                "p-1 md:p-2 border-b border-green-500 text-center",
                              children: "Modalidade",
                            }),
                            (0, n.jsx)("th", {
                              className:
                                "p-1 md:p-2 border-b border-green-500 text-center",
                              children: "Valor",
                            }),
                            (0, n.jsx)("th", {
                              className:
                                "p-1 md:p-2 border-b border-green-500 text-center",
                              children: "Loteria",
                            }),
                            (0, n.jsx)("th", {
                              className:
                                "p-1 md:p-2 border-b border-green-500 text-center",
                              children: "Hor\xe1rio",
                            }),
                            (0, n.jsx)("th", {
                              className:
                                "p-1 md:p-2 border-b border-green-500 text-center",
                              children: "Premia\xe7\xe3o",
                            }),
                            (0, n.jsx)("th", {
                              className:
                                "p-1 md:p-2 border-b border-green-500 text-center",
                              children: "Bilhete",
                            }),
                            (0, n.jsx)("th", {
                              className:
                                "p-1 md:p-2 border-b border-green-500 text-center",
                              children: "Estado",
                            }),
                            (0, n.jsx)("th", {
                              className:
                                "p-1 md:p-2 border-b border-green-500 text-center",
                              children: "Recebido",
                            }),
                            (0, n.jsx)("th", {
                              className:
                                "p-1 md:p-2 border-b border-green-500 text-center",
                              children: "Data",
                            }),
                          ],
                        }),
                      }),
                      (0, n.jsx)("tbody", {
                        children: r.map((e) =>
                          (0, n.jsxs)(
                            "tr",
                            {
                              children: [
                                (0, n.jsx)("td", {
                                  className:
                                    "p-1 md:p-2 border-b border-green-500 text-center",
                                  children: (0, n.jsx)("button", {
                                    onClick: () => u(e),
                                    className:
                                      "bg-green-600 text-white px-2 py rounded",
                                    children: "Ver",
                                  }),
                                }),
                                (0, n.jsx)("td", {
                                  className:
                                    "p-1 md:p-2 border-b border-green-500 text-center",
                                  children: e.modality,
                                }),
                                (0, n.jsx)("td", {
                                  className:
                                    "p-1 md:p-2 border-b border-green-500 text-center",
                                  children: (0, d.az)(p(e)),
                                }),
                                (0, n.jsx)("td", {
                                  className:
                                    "p-1 md:p-2 border-b border-green-500 text-center",
                                  children: y(e.lottery),
                                }),
                                (0, n.jsx)("td", {
                                  className:
                                    "p-1 md:p-2 border-b border-green-500 text-center",
                                  children: x(e.lottery),
                                }),
                                (0, n.jsx)("td", {
                                  className:
                                    "p-1 md:p-2 border-b border-green-500 text-center",
                                  children: (0, d.az)(b(e)),
                                }),
                                (0, n.jsx)("td", {
                                  className:
                                    "p-1 md:p-2 border-b border-green-500 text-center",
                                  children: e._id
                                    ? e._id.toString().slice(-6)
                                    : "",
                                }),
                                (0, n.jsx)("td", {
                                  className:
                                    "p-1 md:p-2 border-b border-green-500 text-center",
                                  children: e.cancelled
                                    ? "Cancelado"
                                    : e.won
                                    ? "\uD83C\uDFC6"
                                    : null === e.won
                                    ? "Aguardando"
                                    : "\uD83D\uDD34",
                                }),
                                (0, n.jsx)("td", {
                                  className:
                                    "p-1 md:p-2 border-b border-green-500 text-center",
                                  children: (0, d.az)(e.result.claim),
                                }),
                                (0, n.jsx)("td", {
                                  className:
                                    "p-1 md:p-2 border-b border-green-500 text-center",
                                  children: e.createdAt,
                                }),
                              ],
                            },
                            e._id
                          )
                        ),
                      }),
                    ],
                  }),
                }),
                (0, n.jsxs)("div", {
                  className: "flex justify-between items-center mt-4",
                  children: [
                    (0, n.jsx)("button", {
                      className:
                        "px-2 py-1 text-xs md:px-4 md:py-2 md:text-base text-white border border-green-500 rounded disabled:opacity-50",
                      disabled: 1 === s,
                      onClick: () => c((e) => e - 1),
                      children: "Anterior",
                    }),
                    (0, n.jsxs)("div", {
                      className: "text-sm md:text-base font-bold text-white",
                      children: ["P\xe1gina ", s],
                    }),
                    (0, n.jsx)("button", {
                      className:
                        "px-2 py-1 text-xs md:px-4 md:py-2 md:text-base text-white border border-green-500 rounded disabled:opacity-50",
                      disabled: r.length < 10,
                      onClick: () => c((e) => e + 1),
                      children: "Pr\xf3xima",
                    }),
                  ],
                }),
              ],
            })
          );
        },
        N = () =>
          (0, n.jsxs)(n.Fragment, {
            children: [
              (0, n.jsx)("h1", {
                className: "text-white font-bold text-base",
                children: "Veja nossa cota\xe7\xe3o",
              }),
              (0, n.jsx)("p", {
                className: "text-white mb-4 text-sm",
                children:
                  "Somos a plataforma com a maior cota\xe7\xe3o do mercado",
              }),
              (0, n.jsx)("div", {
                className: "flex flex-col mt-10 overflow-x-auto",
                children: (0, n.jsx)("div", {
                  className:
                    "flex flex-col items-start bg-black p-4 rounded-lg mb-4 w-full md:max-w-lg",
                  children: (0, n.jsxs)("table", {
                    className:
                      "min-w-full bg-black rounded-lg overflow-hidden shadow-md",
                    children: [
                      (0, n.jsx)("thead", {
                        className: "bg-black",
                        children: (0, n.jsxs)("tr", {
                          children: [
                            (0, n.jsx)("th", {
                              className:
                                "py-2 px-4 md:px-5 text-sm text-white text-start font-semibold",
                              children: "Modalidade",
                            }),
                            (0, n.jsx)("th", {
                              className:
                                "py-2 px-4 md:px-5 text-sm text-white text-start font-semibold",
                              children: "Cota\xe7\xe3o",
                            }),
                          ],
                        }),
                      }),
                      (0, n.jsx)("tbody", {
                        children: [
                          { modalidade: "Grupo", cotacao: "1x R$ 18,00" },
                          { modalidade: "Milhar", cotacao: "1x R$ 5.000,00" },
                          { modalidade: "Centena", cotacao: "1x R$ 600,00" },
                          { modalidade: "Dezena", cotacao: "1x R$ 60,00" },
                          { modalidade: "Unidade", cotacao: "1x R$ 6,00" },
                          {
                            modalidade: "Passe-vai 1/2",
                            cotacao: "1x R$ 160,00",
                          },
                          {
                            modalidade: "Passe-vai 1/5",
                            cotacao: "1x R$ 90,00",
                          },
                          {
                            modalidade: "Passe-vai-vem 1/2",
                            cotacao: "1x R$ 90,00",
                          },
                          {
                            modalidade: "Passe-vai-vem 1/5",
                            cotacao: "1x R$ 45,00",
                          },
                          {
                            modalidade: "Duque de dezena 1/5",
                            cotacao: "1x R$ 300,00",
                          },
                          {
                            modalidade: "Terno de dezena 1/5",
                            cotacao: "1x R$ 5.000,00",
                          },
                          {
                            modalidade: "Dupla de grupo 1/5",
                            cotacao: "1x R$ 16,00",
                          },
                          {
                            modalidade: "Terno de grupo 1/3",
                            cotacao: "1x R$ 1.300,00",
                          },
                          {
                            modalidade: "Terno de grupo 1/5",
                            cotacao: "1x R$ 150,00",
                          },
                          {
                            modalidade: "Quadra de grupo 1/5",
                            cotacao: "1x R$ 1.000,00",
                          },
                          {
                            modalidade: "Quina de Grupo 1/5",
                            cotacao: "1x R$ 5.000,00",
                          },
                        ].map((e, a) =>
                          (0, n.jsxs)(
                            "tr",
                            {
                              className: a % 2 == 0 ? "bg-green-950" : "",
                              children: [
                                (0, n.jsx)("td", {
                                  className:
                                    "py-2 px-4 text-white text-xs md:text-sm text-start md:px-5",
                                  children: e.modalidade,
                                }),
                                (0, n.jsx)("td", {
                                  className:
                                    "py-2 px-4 text-white text-xs md:text-sm text-start md:px-5",
                                  children: e.cotacao,
                                }),
                              ],
                            },
                            a
                          )
                        ),
                      }),
                    ],
                  }),
                }),
              }),
            ],
          }),
        j = (e) => {
          let { animals: a, selectedAnimals: i, setSelectedAnimals: l } = e;
          return (0, n.jsxs)("div", {
            children: [
              (0, n.jsx)("div", {
                className: "mb-2",
                children: (0, n.jsxs)("p", {
                  className: "text-sm",
                  children: ["Escolha o grupo: ", i.join(",")],
                }),
              }),
              (0, n.jsx)("div", {
                className: "flex flex-wrap select-none",
                children: a.map((e) =>
                  (0, n.jsx)(
                    "div",
                    {
                      className:
                        "btn-group-toggle p-4 border rounded text-white ".concat(
                          i.includes(e.group)
                            ? "border-b-2 border-green-500 bg-black"
                            : "border-b-2 border-transparent bg-gray-800 hover:bg-black",
                          " w-32 h-32 sm:w-32 sm:h-32 md:w-28 md:h-28 m-2"
                        ),
                      onClick: () => {
                        if ("?" === e.group) {
                          if (i.length < 10) {
                            let e;
                            do
                              e = a.filter((e) => "?" !== e.group)[
                                Math.floor(Math.random() * (a.length - 1))
                              ].group;
                            while (i.includes(e));
                            l((a) => [...a, e]);
                          } else {
                            let e;
                            do
                              e = a.filter((e) => "?" !== e.group)[
                                Math.floor(Math.random() * (a.length - 1))
                              ].group;
                            while (i.includes(e));
                            l((a) => [...a.slice(1), e]);
                          }
                        } else
                          l((a) =>
                            a.includes(e.group)
                              ? a.filter((a) => a !== e.group)
                              : a.length < 10
                              ? [...a, e.group]
                              : [...a.slice(1), e.group]
                          );
                      },
                      children: (0, n.jsxs)("div", {
                        className: "animal grid grid-rows-5 gap-2 h-full",
                        children: [
                          (0, n.jsx)("div", {
                            className: "flex justify-start",
                            children: (0, n.jsx)("p", {
                              className: "mb-2 text-xs",
                              children: e.group,
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-center items-center mb-2",
                            children: (0, n.jsx)("img", {
                              src: e.img,
                              alt: e.name,
                              className: "animal-img",
                              style: {
                                width: "30px",
                                height: "30px",
                                marginTop: "30px",
                              },
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-end items-center mb-2",
                            children: (0, n.jsx)("div", {
                              className: "flex flex-col items-end",
                              children: e.numbers.map((e) =>
                                (0, n.jsx)(
                                  "p",
                                  { className: "text-xs", children: e },
                                  e
                                )
                              ),
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-center",
                            children: (0, n.jsx)("p", {
                              className: "animal-name text-xs mt-3.5",
                              children: e.name,
                            }),
                          }),
                        ],
                      }),
                    },
                    e.group
                  )
                ),
              }),
            ],
          });
        },
        f = (e) => {
          let { animals: a, selectedAnimals: i, setSelectedAnimals: l } = e,
            r = () => {
              let e,
                i,
                n = a.filter((e) => "?" !== e.group);
              return (
                (e = Math.floor(Math.random() * n.length)),
                (i = Math.floor(Math.random() * n.length)),
                [n[e].group, n[i].group]
              );
            };
          return (0, n.jsxs)("div", {
            children: [
              (0, n.jsx)("div", {
                className: "mb-2",
                children: (0, n.jsxs)("p", {
                  className: "text-sm",
                  children: ["Escolha 2 grupos: ", i.join(",")],
                }),
              }),
              (0, n.jsx)("div", {
                className: "flex flex-wrap select-none",
                children: a.map((e) =>
                  (0, n.jsx)(
                    "div",
                    {
                      className:
                        "btn-group-toggle p-4 border rounded text-white ".concat(
                          i.includes(e.group)
                            ? "border-b-2 border-green-500 bg-black"
                            : "border-b-2 border-transparent bg-gray-800 hover:bg-black",
                          " w-32 h-32 sm:w-32 sm:h-32 md:w-28 md:h-28 m-2"
                        ),
                      onClick: () => {
                        if ("?" === e.group) {
                          let e = r();
                          l(e);
                        } else
                          l((a) => {
                            let i = [...a];
                            return (
                              2 === i.length && i.shift(), i.push(e.group), i
                            );
                          });
                      },
                      children: (0, n.jsxs)("div", {
                        className: "animal grid grid-rows-5 gap-2 h-full",
                        children: [
                          (0, n.jsx)("div", {
                            className: "flex justify-start",
                            children: (0, n.jsx)("p", {
                              className: "mb-2 text-xs",
                              children: e.group,
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-center items-center mb-2",
                            children: (0, n.jsx)("img", {
                              src: e.img,
                              alt: e.name,
                              className: "animal-img",
                              style: {
                                width: "30px",
                                height: "30px",
                                marginTop: "30px",
                              },
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-end items-center mb-2",
                            children: (0, n.jsx)("div", {
                              className: "flex flex-col items-end",
                              children: e.numbers.map((e) =>
                                (0, n.jsx)(
                                  "p",
                                  { className: "text-xs", children: e },
                                  e
                                )
                              ),
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-center",
                            children: (0, n.jsx)("p", {
                              className: "animal-name text-xs mt-3.5",
                              children: e.name,
                            }),
                          }),
                        ],
                      }),
                    },
                    e.group
                  )
                ),
              }),
            ],
          });
        },
        v = (e) => {
          let { animals: a, selectedAnimals: i, setSelectedAnimals: l } = e,
            r = () => {
              let e,
                i,
                n = a.filter((e) => "?" !== e.group);
              return (
                (e = Math.floor(Math.random() * n.length)),
                (i = Math.floor(Math.random() * n.length)),
                [n[e].group, n[i].group]
              );
            };
          return (0, n.jsxs)("div", {
            children: [
              (0, n.jsx)("div", {
                className: "mb-2",
                children: (0, n.jsxs)("p", {
                  className: "text-sm",
                  children: ["Escolha 2 grupos: ", i.join(",")],
                }),
              }),
              (0, n.jsx)("div", {
                className: "flex flex-wrap select-none",
                children: a.map((e) =>
                  (0, n.jsx)(
                    "div",
                    {
                      className:
                        "btn-group-toggle p-4 border rounded text-white ".concat(
                          i.includes(e.group)
                            ? "border-b-2 border-green-500 bg-black"
                            : "border-b-2 border-transparent bg-gray-800 hover:bg-black",
                          " w-32 h-32 sm:w-32 sm:h-32 md:w-28 md:h-28 m-2"
                        ),
                      onClick: () => {
                        if ("?" === e.group) {
                          let e = r();
                          l(e);
                        } else
                          l((a) => {
                            let i = [...a];
                            return (
                              2 === i.length && i.shift(), i.push(e.group), i
                            );
                          });
                      },
                      children: (0, n.jsxs)("div", {
                        className: "animal grid grid-rows-5 gap-2 h-full",
                        children: [
                          (0, n.jsx)("div", {
                            className: "flex justify-start",
                            children: (0, n.jsx)("p", {
                              className: "mb-2 text-xs",
                              children: e.group,
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-center items-center mb-2",
                            children: (0, n.jsx)("img", {
                              src: e.img,
                              alt: e.name,
                              className: "animal-img",
                              style: {
                                width: "30px",
                                height: "30px",
                                marginTop: "30px",
                              },
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-end items-center mb-2",
                            children: (0, n.jsx)("div", {
                              className: "flex flex-col items-end",
                              children: e.numbers.map((e) =>
                                (0, n.jsx)(
                                  "p",
                                  { className: "text-xs", children: e },
                                  e
                                )
                              ),
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-center",
                            children: (0, n.jsx)("p", {
                              className: "animal-name text-xs mt-3.5",
                              children: e.name,
                            }),
                          }),
                        ],
                      }),
                    },
                    e.group
                  )
                ),
              }),
            ],
          });
        },
        D = (e) => {
          let { animals: a, selectedAnimals: i, setSelectedAnimals: l } = e,
            r = () => {
              let e,
                i,
                n,
                l = a.filter((e) => "?" !== e.group);
              return (
                (e = Math.floor(Math.random() * l.length)),
                (i = Math.floor(Math.random() * l.length)),
                (n = Math.floor(Math.random() * l.length)),
                [l[e].group, l[i].group, l[n].group]
              );
            };
          return (0, n.jsxs)("div", {
            children: [
              (0, n.jsx)("div", {
                className: "mb-2",
                children: (0, n.jsxs)("p", {
                  className: "text-sm",
                  children: ["Escolha 3 grupos: ", i.join(",")],
                }),
              }),
              (0, n.jsx)("div", {
                className: "flex flex-wrap select-none",
                children: a.map((e) =>
                  (0, n.jsx)(
                    "div",
                    {
                      className:
                        "btn-group-toggle p-4 border rounded text-white ".concat(
                          i.includes(e.group)
                            ? "border-b-2 border-green-500 bg-black"
                            : "border-b-2 border-transparent bg-gray-800 hover:bg-black",
                          " w-32 h-32 sm:w-32 sm:h-32 md:w-28 md:h-28 m-2"
                        ),
                      onClick: () => {
                        if ("?" === e.group) {
                          let e = r();
                          l(e);
                        } else
                          l((a) => {
                            let i = [...a];
                            return (
                              3 === i.length && i.shift(), i.push(e.group), i
                            );
                          });
                      },
                      children: (0, n.jsxs)("div", {
                        className: "animal grid grid-rows-5 gap-2 h-full",
                        children: [
                          (0, n.jsx)("div", {
                            className: "flex justify-start",
                            children: (0, n.jsx)("p", {
                              className: "mb-2 text-xs",
                              children: e.group,
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-center items-center mb-2",
                            children: (0, n.jsx)("img", {
                              src: e.img,
                              alt: e.name,
                              className: "animal-img",
                              style: {
                                width: "30px",
                                height: "30px",
                                marginTop: "30px",
                              },
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-end items-center mb-2",
                            children: (0, n.jsx)("div", {
                              className: "flex flex-col items-end",
                              children: e.numbers.map((e) =>
                                (0, n.jsx)(
                                  "p",
                                  { className: "text-xs", children: e },
                                  e
                                )
                              ),
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-center",
                            children: (0, n.jsx)("p", {
                              className: "animal-name text-xs mt-3.5",
                              children: e.name,
                            }),
                          }),
                        ],
                      }),
                    },
                    e.group
                  )
                ),
              }),
            ],
          });
        },
        S = (e) => {
          let { animals: a, selectedAnimals: i, setSelectedAnimals: l } = e,
            r = () => {
              let e,
                i,
                n,
                l,
                r = a.filter((e) => "?" !== e.group);
              return (
                (e = Math.floor(Math.random() * r.length)),
                (i = Math.floor(Math.random() * r.length)),
                (n = Math.floor(Math.random() * r.length)),
                (l = Math.floor(Math.random() * r.length)),
                [r[e].group, r[i].group, r[n].group, r[l].group]
              );
            };
          return (0, n.jsxs)("div", {
            children: [
              (0, n.jsx)("div", {
                className: "mb-2",
                children: (0, n.jsxs)("p", {
                  className: "text-sm",
                  children: ["Escolha 4 grupos: ", i.join(",")],
                }),
              }),
              (0, n.jsx)("div", {
                className: "flex flex-wrap select-none",
                children: a.map((e) =>
                  (0, n.jsx)(
                    "div",
                    {
                      className:
                        "btn-group-toggle p-4 border rounded text-white ".concat(
                          i.includes(e.group)
                            ? "border-b-2 border-green-500 bg-black"
                            : "border-b-2 border-transparent bg-gray-800 hover:bg-black",
                          " w-32 h-32 sm:w-32 sm:h-32 md:w-28 md:h-28 m-2"
                        ),
                      onClick: () => {
                        if ("?" === e.group) {
                          let e = r();
                          l(e);
                        } else
                          l((a) => {
                            let i = [...a];
                            return (
                              4 === i.length && i.shift(), i.push(e.group), i
                            );
                          });
                      },
                      children: (0, n.jsxs)("div", {
                        className: "animal grid grid-rows-5 gap-2 h-full",
                        children: [
                          (0, n.jsx)("div", {
                            className: "flex justify-start",
                            children: (0, n.jsx)("p", {
                              className: "mb-2 text-xs",
                              children: e.group,
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-center items-center mb-2",
                            children: (0, n.jsx)("img", {
                              src: e.img,
                              alt: e.name,
                              className: "animal-img",
                              style: {
                                width: "30px",
                                height: "30px",
                                marginTop: "30px",
                              },
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-end items-center mb-2",
                            children: (0, n.jsx)("div", {
                              className: "flex flex-col items-end",
                              children: e.numbers.map((e) =>
                                (0, n.jsx)(
                                  "p",
                                  { className: "text-xs", children: e },
                                  e
                                )
                              ),
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-center",
                            children: (0, n.jsx)("p", {
                              className: "animal-name text-xs mt-3.5",
                              children: e.name,
                            }),
                          }),
                        ],
                      }),
                    },
                    e.group
                  )
                ),
              }),
            ],
          });
        },
        L = (e) => {
          let { animals: a, selectedAnimals: i, setSelectedAnimals: l } = e,
            r = () => {
              let e,
                i,
                n,
                l,
                r,
                t = a.filter((e) => "?" !== e.group);
              return (
                (e = Math.floor(Math.random() * t.length)),
                (i = Math.floor(Math.random() * t.length)),
                (n = Math.floor(Math.random() * t.length)),
                (l = Math.floor(Math.random() * t.length)),
                (r = Math.floor(Math.random() * t.length)),
                [t[e].group, t[i].group, t[n].group, t[l].group, t[r].group]
              );
            };
          return (0, n.jsxs)("div", {
            children: [
              (0, n.jsx)("div", {
                className: "mb-2",
                children: (0, n.jsxs)("p", {
                  className: "text-sm",
                  children: ["Escolha 5 grupos: ", i.join(",")],
                }),
              }),
              (0, n.jsx)("div", {
                className: "flex flex-wrap select-none",
                children: a.map((e) =>
                  (0, n.jsx)(
                    "div",
                    {
                      className:
                        "btn-group-toggle p-4 border rounded text-white ".concat(
                          i.includes(e.group)
                            ? "border-b-2 border-green-500 bg-black"
                            : "border-b-2 border-transparent bg-gray-800 hover:bg-black",
                          " w-32 h-32 sm:w-32 sm:h-32 md:w-28 md:h-28 m-2"
                        ),
                      onClick: () => {
                        if ("?" === e.group) {
                          let e = r();
                          l(e);
                        } else
                          l((a) => {
                            let i = [...a];
                            return (
                              5 === i.length && i.shift(), i.push(e.group), i
                            );
                          });
                      },
                      children: (0, n.jsxs)("div", {
                        className: "animal grid grid-rows-5 gap-2 h-full",
                        children: [
                          (0, n.jsx)("div", {
                            className: "flex justify-start",
                            children: (0, n.jsx)("p", {
                              className: "mb-2 text-xs",
                              children: e.group,
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-center items-center mb-2",
                            children: (0, n.jsx)("img", {
                              src: e.img,
                              alt: e.name,
                              className: "animal-img",
                              style: {
                                width: "30px",
                                height: "30px",
                                marginTop: "30px",
                              },
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-end items-center mb-2",
                            children: (0, n.jsx)("div", {
                              className: "flex flex-col items-end",
                              children: e.numbers.map((e) =>
                                (0, n.jsx)(
                                  "p",
                                  { className: "text-xs", children: e },
                                  e
                                )
                              ),
                            }),
                          }),
                          (0, n.jsx)("div", {
                            className: "flex justify-center",
                            children: (0, n.jsx)("p", {
                              className: "animal-name text-xs mt-3.5",
                              children: e.name,
                            }),
                          }),
                        ],
                      }),
                    },
                    e.group
                  )
                ),
              }),
            ],
          });
        },
        J = JSON.parse(
          '["Aaren","Aarika","Abagael","Abagail","Abbe","Abbey","Abbi","Abbie","Abby","Abbye","Abigael","Abigail","Abigale","Abra","Ada","Adah","Adaline","Adan","Adara","Adda","Addi","Addia","Addie","Addy","Adel","Adela","Adelaida","Adelaide","Adele","Adelheid","Adelice","Adelina","Adelind","Adeline","Adella","Adelle","Adena","Adey","Adi","Adiana","Adina","Adora","Adore","Adoree","Adorne","Adrea","Adria","Adriaens","Adrian","Adriana","Adriane","Adrianna","Adrianne","Adriena","Adrienne","Aeriel","Aeriela","Aeriell","Afton","Ag","Agace","Agata","Agatha","Agathe","Aggi","Aggie","Aggy","Agna","Agnella","Agnes","Agnese","Agnesse","Agneta","Agnola","Agretha","Aida","Aidan","Aigneis","Aila","Aile","Ailee","Aileen","Ailene","Ailey","Aili","Ailina","Ailis","Ailsun","Ailyn","Aime","Aimee","Aimil","Aindrea","Ainslee","Ainsley","Ainslie","Ajay","Alaine","Alameda","Alana","Alanah","Alane","Alanna","Alayne","Alberta","Albertina","Albertine","Albina","Alecia","Aleda","Aleece","Aleen","Alejandra","Alejandrina","Alena","Alene","Alessandra","Aleta","Alethea","Alex","Alexa","Alexandra","Alexandrina","Alexi","Alexia","Alexina","Alexine","Alexis","Alfi","Alfie","Alfreda","Alfy","Ali","Alia","Alica","Alice","Alicea","Alicia","Alida","Alidia","Alie","Alika","Alikee","Alina","Aline","Alis","Alisa","Alisha","Alison","Alissa","Alisun","Alix","Aliza","Alla","Alleen","Allegra","Allene","Alli","Allianora","Allie","Allina","Allis","Allison","Allissa","Allix","Allsun","Allx","Ally","Allyce","Allyn","Allys","Allyson","Alma","Almeda","Almeria","Almeta","Almira","Almire","Aloise","Aloisia","Aloysia","Alta","Althea","Alvera","Alverta","Alvina","Alvinia","Alvira","Alyce","Alyda","Alys","Alysa","Alyse","Alysia","Alyson","Alyss","Alyssa","Amabel","Amabelle","Amalea","Amalee","Amaleta","Amalia","Amalie","Amalita","Amalle","Amanda","Amandi","Amandie","Amandy","Amara","Amargo","Amata","Amber","Amberly","Ambur","Ame","Amelia","Amelie","Amelina","Ameline","Amelita","Ami","Amie","Amii","Amil","Amitie","Amity","Ammamaria","Amy","Amye","Ana","Anabal","Anabel","Anabella","Anabelle","Analiese","Analise","Anallese","Anallise","Anastasia","Anastasie","Anastassia","Anatola","Andee","Andeee","Anderea","Andi","Andie","Andra","Andrea","Andreana","Andree","Andrei","Andria","Andriana","Andriette","Andromache","Andy","Anestassia","Anet","Anett","Anetta","Anette","Ange","Angel","Angela","Angele","Angelia","Angelica","Angelika","Angelina","Angeline","Angelique","Angelita","Angelle","Angie","Angil","Angy","Ania","Anica","Anissa","Anita","Anitra","Anjanette","Anjela","Ann","Ann-Marie","Anna","Anna-Diana","Anna-Diane","Anna-Maria","Annabal","Annabel","Annabela","Annabell","Annabella","Annabelle","Annadiana","Annadiane","Annalee","Annaliese","Annalise","Annamaria","Annamarie","Anne","Anne-Corinne","Anne-Marie","Annecorinne","Anneliese","Annelise","Annemarie","Annetta","Annette","Anni","Annice","Annie","Annis","Annissa","Annmaria","Annmarie","Annnora","Annora","Anny","Anselma","Ansley","Anstice","Anthe","Anthea","Anthia","Anthiathia","Antoinette","Antonella","Antonetta","Antonia","Antonie","Antonietta","Antonina","Anya","Appolonia","April","Aprilette","Ara","Arabel","Arabela","Arabele","Arabella","Arabelle","Arda","Ardath","Ardeen","Ardelia","Ardelis","Ardella","Ardelle","Arden","Ardene","Ardenia","Ardine","Ardis","Ardisj","Ardith","Ardra","Ardyce","Ardys","Ardyth","Aretha","Ariadne","Ariana","Aridatha","Ariel","Ariela","Ariella","Arielle","Arlana","Arlee","Arleen","Arlen","Arlena","Arlene","Arleta","Arlette","Arleyne","Arlie","Arliene","Arlina","Arlinda","Arline","Arluene","Arly","Arlyn","Arlyne","Aryn","Ashely","Ashia","Ashien","Ashil","Ashla","Ashlan","Ashlee","Ashleigh","Ashlen","Ashley","Ashli","Ashlie","Ashly","Asia","Astra","Astrid","Astrix","Atalanta","Athena","Athene","Atlanta","Atlante","Auberta","Aubine","Aubree","Aubrette","Aubrey","Aubrie","Aubry","Audi","Audie","Audra","Audre","Audrey","Audrie","Audry","Audrye","Audy","Augusta","Auguste","Augustina","Augustine","Aundrea","Aura","Aurea","Aurel","Aurelea","Aurelia","Aurelie","Auria","Aurie","Aurilia","Aurlie","Auroora","Aurora","Aurore","Austin","Austina","Austine","Ava","Aveline","Averil","Averyl","Avie","Avis","Aviva","Avivah","Avril","Avrit","Ayn","Bab","Babara","Babb","Babbette","Babbie","Babette","Babita","Babs","Bambi","Bambie","Bamby","Barb","Barbabra","Barbara","Barbara-Anne","Barbaraanne","Barbe","Barbee","Barbette","Barbey","Barbi","Barbie","Barbra","Barby","Bari","Barrie","Barry","Basia","Bathsheba","Batsheva","Bea","Beatrice","Beatrisa","Beatrix","Beatriz","Bebe","Becca","Becka","Becki","Beckie","Becky","Bee","Beilul","Beitris","Bekki","Bel","Belia","Belicia","Belinda","Belita","Bell","Bella","Bellanca","Belle","Bellina","Belva","Belvia","Bendite","Benedetta","Benedicta","Benedikta","Benetta","Benita","Benni","Bennie","Benny","Benoite","Berenice","Beret","Berget","Berna","Bernadene","Bernadette","Bernadina","Bernadine","Bernardina","Bernardine","Bernelle","Bernete","Bernetta","Bernette","Berni","Bernice","Bernie","Bernita","Berny","Berri","Berrie","Berry","Bert","Berta","Berte","Bertha","Berthe","Berti","Bertie","Bertina","Bertine","Berty","Beryl","Beryle","Bess","Bessie","Bessy","Beth","Bethanne","Bethany","Bethena","Bethina","Betsey","Betsy","Betta","Bette","Bette-Ann","Betteann","Betteanne","Betti","Bettina","Bettine","Betty","Bettye","Beulah","Bev","Beverie","Beverlee","Beverley","Beverlie","Beverly","Bevvy","Bianca","Bianka","Bibbie","Bibby","Bibbye","Bibi","Biddie","Biddy","Bidget","Bili","Bill","Billi","Billie","Billy","Billye","Binni","Binnie","Binny","Bird","Birdie","Birgit","Birgitta","Blair","Blaire","Blake","Blakelee","Blakeley","Blanca","Blanch","Blancha","Blanche","Blinni","Blinnie","Blinny","Bliss","Blisse","Blithe","Blondell","Blondelle","Blondie","Blondy","Blythe","Bobbe","Bobbee","Bobbette","Bobbi","Bobbie","Bobby","Bobbye","Bobette","Bobina","Bobine","Bobinette","Bonita","Bonnee","Bonni","Bonnibelle","Bonnie","Bonny","Brana","Brandais","Brande","Brandea","Brandi","Brandice","Brandie","Brandise","Brandy","Breanne","Brear","Bree","Breena","Bren","Brena","Brenda","Brenn","Brenna","Brett","Bria","Briana","Brianna","Brianne","Bride","Bridget","Bridgette","Bridie","Brier","Brietta","Brigid","Brigida","Brigit","Brigitta","Brigitte","Brina","Briney","Brinn","Brinna","Briny","Brit","Brita","Britney","Britni","Britt","Britta","Brittan","Brittaney","Brittani","Brittany","Britte","Britteny","Brittne","Brittney","Brittni","Brook","Brooke","Brooks","Brunhilda","Brunhilde","Bryana","Bryn","Bryna","Brynn","Brynna","Brynne","Buffy","Bunni","Bunnie","Bunny","Cacilia","Cacilie","Cahra","Cairistiona","Caitlin","Caitrin","Cal","Calida","Calla","Calley","Calli","Callida","Callie","Cally","Calypso","Cam","Camala","Camel","Camella","Camellia","Cami","Camila","Camile","Camilla","Camille","Cammi","Cammie","Cammy","Candace","Candi","Candice","Candida","Candide","Candie","Candis","Candra","Candy","Caprice","Cara","Caralie","Caren","Carena","Caresa","Caressa","Caresse","Carey","Cari","Caria","Carie","Caril","Carilyn","Carin","Carina","Carine","Cariotta","Carissa","Carita","Caritta","Carla","Carlee","Carleen","Carlen","Carlene","Carley","Carlie","Carlin","Carlina","Carline","Carlita","Carlota","Carlotta","Carly","Carlye","Carlyn","Carlynn","Carlynne","Carma","Carmel","Carmela","Carmelia","Carmelina","Carmelita","Carmella","Carmelle","Carmen","Carmencita","Carmina","Carmine","Carmita","Carmon","Caro","Carol","Carol-Jean","Carola","Carolan","Carolann","Carole","Carolee","Carolin","Carolina","Caroline","Caroljean","Carolyn","Carolyne","Carolynn","Caron","Carree","Carri","Carrie","Carrissa","Carroll","Carry","Cary","Caryl","Caryn","Casandra","Casey","Casi","Casie","Cass","Cassandra","Cassandre","Cassandry","Cassaundra","Cassey","Cassi","Cassie","Cassondra","Cassy","Catarina","Cate","Caterina","Catha","Catharina","Catharine","Cathe","Cathee","Catherin","Catherina","Catherine","Cathi","Cathie","Cathleen","Cathlene","Cathrin","Cathrine","Cathryn","Cathy","Cathyleen","Cati","Catie","Catina","Catlaina","Catlee","Catlin","Catrina","Catriona","Caty","Caye","Cayla","Cecelia","Cecil","Cecile","Ceciley","Cecilia","Cecilla","Cecily","Ceil","Cele","Celene","Celesta","Celeste","Celestia","Celestina","Celestine","Celestyn","Celestyna","Celia","Celie","Celina","Celinda","Celine","Celinka","Celisse","Celka","Celle","Cesya","Chad","Chanda","Chandal","Chandra","Channa","Chantal","Chantalle","Charil","Charin","Charis","Charissa","Charisse","Charita","Charity","Charla","Charlean","Charleen","Charlena","Charlene","Charline","Charlot","Charlotta","Charlotte","Charmain","Charmaine","Charmane","Charmian","Charmine","Charmion","Charo","Charyl","Chastity","Chelsae","Chelsea","Chelsey","Chelsie","Chelsy","Cher","Chere","Cherey","Cheri","Cherianne","Cherice","Cherida","Cherie","Cherilyn","Cherilynn","Cherin","Cherise","Cherish","Cherlyn","Cherri","Cherrita","Cherry","Chery","Cherye","Cheryl","Cheslie","Chiarra","Chickie","Chicky","Chiquia","Chiquita","Chlo","Chloe","Chloette","Chloris","Chris","Chrissie","Chrissy","Christa","Christabel","Christabella","Christal","Christalle","Christan","Christean","Christel","Christen","Christi","Christian","Christiana","Christiane","Christie","Christin","Christina","Christine","Christy","Christye","Christyna","Chrysa","Chrysler","Chrystal","Chryste","Chrystel","Cicely","Cicily","Ciel","Cilka","Cinda","Cindee","Cindelyn","Cinderella","Cindi","Cindie","Cindra","Cindy","Cinnamon","Cissiee","Cissy","Clair","Claire","Clara","Clarabelle","Clare","Claresta","Clareta","Claretta","Clarette","Clarey","Clari","Claribel","Clarice","Clarie","Clarinda","Clarine","Clarissa","Clarisse","Clarita","Clary","Claude","Claudelle","Claudetta","Claudette","Claudia","Claudie","Claudina","Claudine","Clea","Clem","Clemence","Clementia","Clementina","Clementine","Clemmie","Clemmy","Cleo","Cleopatra","Clerissa","Clio","Clo","Cloe","Cloris","Clotilda","Clovis","Codee","Codi","Codie","Cody","Coleen","Colene","Coletta","Colette","Colleen","Collen","Collete","Collette","Collie","Colline","Colly","Con","Concettina","Conchita","Concordia","Conni","Connie","Conny","Consolata","Constance","Constancia","Constancy","Constanta","Constantia","Constantina","Constantine","Consuela","Consuelo","Cookie","Cora","Corabel","Corabella","Corabelle","Coral","Coralie","Coraline","Coralyn","Cordelia","Cordelie","Cordey","Cordi","Cordie","Cordula","Cordy","Coreen","Corella","Corenda","Corene","Coretta","Corette","Corey","Cori","Corie","Corilla","Corina","Corine","Corinna","Corinne","Coriss","Corissa","Corliss","Corly","Cornela","Cornelia","Cornelle","Cornie","Corny","Correna","Correy","Corri","Corrianne","Corrie","Corrina","Corrine","Corrinne","Corry","Cortney","Cory","Cosetta","Cosette","Costanza","Courtenay","Courtnay","Courtney","Crin","Cris","Crissie","Crissy","Crista","Cristabel","Cristal","Cristen","Cristi","Cristie","Cristin","Cristina","Cristine","Cristionna","Cristy","Crysta","Crystal","Crystie","Cthrine","Cyb","Cybil","Cybill","Cymbre","Cynde","Cyndi","Cyndia","Cyndie","Cyndy","Cynthea","Cynthia","Cynthie","Cynthy","Dacey","Dacia","Dacie","Dacy","Dael","Daffi","Daffie","Daffy","Dagmar","Dahlia","Daile","Daisey","Daisi","Daisie","Daisy","Dale","Dalenna","Dalia","Dalila","Dallas","Daloris","Damara","Damaris","Damita","Dana","Danell","Danella","Danette","Dani","Dania","Danica","Danice","Daniela","Daniele","Daniella","Danielle","Danika","Danila","Danit","Danita","Danna","Danni","Dannie","Danny","Dannye","Danya","Danyelle","Danyette","Daphene","Daphna","Daphne","Dara","Darb","Darbie","Darby","Darcee","Darcey","Darci","Darcie","Darcy","Darda","Dareen","Darell","Darelle","Dari","Daria","Darice","Darla","Darleen","Darlene","Darline","Darlleen","Daron","Darrelle","Darryl","Darsey","Darsie","Darya","Daryl","Daryn","Dasha","Dasi","Dasie","Dasya","Datha","Daune","Daveen","Daveta","Davida","Davina","Davine","Davita","Dawn","Dawna","Dayle","Dayna","Ddene","De","Deana","Deane","Deanna","Deanne","Deb","Debbi","Debbie","Debby","Debee","Debera","Debi","Debor","Debora","Deborah","Debra","Dede","Dedie","Dedra","Dee","Dee Dee","Deeann","Deeanne","Deedee","Deena","Deerdre","Deeyn","Dehlia","Deidre","Deina","Deirdre","Del","Dela","Delcina","Delcine","Delia","Delila","Delilah","Delinda","Dell","Della","Delly","Delora","Delores","Deloria","Deloris","Delphine","Delphinia","Demeter","Demetra","Demetria","Demetris","Dena","Deni","Denice","Denise","Denna","Denni","Dennie","Denny","Deny","Denys","Denyse","Deonne","Desdemona","Desirae","Desiree","Desiri","Deva","Devan","Devi","Devin","Devina","Devinne","Devon","Devondra","Devonna","Devonne","Devora","Di","Diahann","Dian","Diana","Diandra","Diane","Diane-Marie","Dianemarie","Diann","Dianna","Dianne","Diannne","Didi","Dido","Diena","Dierdre","Dina","Dinah","Dinnie","Dinny","Dion","Dione","Dionis","Dionne","Dita","Dix","Dixie","Dniren","Dode","Dodi","Dodie","Dody","Doe","Doll","Dolley","Dolli","Dollie","Dolly","Dolores","Dolorita","Doloritas","Domeniga","Dominga","Domini","Dominica","Dominique","Dona","Donella","Donelle","Donetta","Donia","Donica","Donielle","Donna","Donnamarie","Donni","Donnie","Donny","Dora","Doralia","Doralin","Doralyn","Doralynn","Doralynne","Dore","Doreen","Dorelia","Dorella","Dorelle","Dorena","Dorene","Doretta","Dorette","Dorey","Dori","Doria","Dorian","Dorice","Dorie","Dorine","Doris","Dorisa","Dorise","Dorita","Doro","Dorolice","Dorolisa","Dorotea","Doroteya","Dorothea","Dorothee","Dorothy","Dorree","Dorri","Dorrie","Dorris","Dorry","Dorthea","Dorthy","Dory","Dosi","Dot","Doti","Dotti","Dottie","Dotty","Dre","Dreddy","Dredi","Drona","Dru","Druci","Drucie","Drucill","Drucy","Drusi","Drusie","Drusilla","Drusy","Dulce","Dulcea","Dulci","Dulcia","Dulciana","Dulcie","Dulcine","Dulcinea","Dulcy","Dulsea","Dusty","Dyan","Dyana","Dyane","Dyann","Dyanna","Dyanne","Dyna","Dynah","Eachelle","Eada","Eadie","Eadith","Ealasaid","Eartha","Easter","Eba","Ebba","Ebonee","Ebony","Eda","Eddi","Eddie","Eddy","Ede","Edee","Edeline","Eden","Edi","Edie","Edin","Edita","Edith","Editha","Edithe","Ediva","Edna","Edwina","Edy","Edyth","Edythe","Effie","Eileen","Eilis","Eimile","Eirena","Ekaterina","Elaina","Elaine","Elana","Elane","Elayne","Elberta","Elbertina","Elbertine","Eleanor","Eleanora","Eleanore","Electra","Eleen","Elena","Elene","Eleni","Elenore","Eleonora","Eleonore","Elfie","Elfreda","Elfrida","Elfrieda","Elga","Elianora","Elianore","Elicia","Elie","Elinor","Elinore","Elisa","Elisabet","Elisabeth","Elisabetta","Elise","Elisha","Elissa","Elita","Eliza","Elizabet","Elizabeth","Elka","Elke","Ella","Elladine","Elle","Ellen","Ellene","Ellette","Elli","Ellie","Ellissa","Elly","Ellyn","Ellynn","Elmira","Elna","Elnora","Elnore","Eloisa","Eloise","Elonore","Elora","Elsa","Elsbeth","Else","Elset","Elsey","Elsi","Elsie","Elsinore","Elspeth","Elsy","Elva","Elvera","Elvina","Elvira","Elwira","Elyn","Elyse","Elysee","Elysha","Elysia","Elyssa","Em","Ema","Emalee","Emalia","Emelda","Emelia","Emelina","Emeline","Emelita","Emelyne","Emera","Emilee","Emili","Emilia","Emilie","Emiline","Emily","Emlyn","Emlynn","Emlynne","Emma","Emmalee","Emmaline","Emmalyn","Emmalynn","Emmalynne","Emmeline","Emmey","Emmi","Emmie","Emmy","Emmye","Emogene","Emyle","Emylee","Engracia","Enid","Enrica","Enrichetta","Enrika","Enriqueta","Eolanda","Eolande","Eran","Erda","Erena","Erica","Ericha","Ericka","Erika","Erin","Erina","Erinn","Erinna","Erma","Ermengarde","Ermentrude","Ermina","Erminia","Erminie","Erna","Ernaline","Ernesta","Ernestine","Ertha","Eryn","Esma","Esmaria","Esme","Esmeralda","Essa","Essie","Essy","Esta","Estel","Estele","Estell","Estella","Estelle","Ester","Esther","Estrella","Estrellita","Ethel","Ethelda","Ethelin","Ethelind","Etheline","Ethelyn","Ethyl","Etta","Etti","Ettie","Etty","Eudora","Eugenia","Eugenie","Eugine","Eula","Eulalie","Eunice","Euphemia","Eustacia","Eva","Evaleen","Evangelia","Evangelin","Evangelina","Evangeline","Evania","Evanne","Eve","Eveleen","Evelina","Eveline","Evelyn","Evey","Evie","Evita","Evonne","Evvie","Evvy","Evy","Eyde","Eydie","Ezmeralda","Fae","Faina","Faith","Fallon","Fan","Fanchette","Fanchon","Fancie","Fancy","Fanechka","Fania","Fanni","Fannie","Fanny","Fanya","Fara","Farah","Farand","Farica","Farra","Farrah","Farrand","Faun","Faunie","Faustina","Faustine","Fawn","Fawne","Fawnia","Fay","Faydra","Faye","Fayette","Fayina","Fayre","Fayth","Faythe","Federica","Fedora","Felecia","Felicdad","Felice","Felicia","Felicity","Felicle","Felipa","Felisha","Felita","Feliza","Fenelia","Feodora","Ferdinanda","Ferdinande","Fern","Fernanda","Fernande","Fernandina","Ferne","Fey","Fiann","Fianna","Fidela","Fidelia","Fidelity","Fifi","Fifine","Filia","Filide","Filippa","Fina","Fiona","Fionna","Fionnula","Fiorenze","Fleur","Fleurette","Flo","Flor","Flora","Florance","Flore","Florella","Florence","Florencia","Florentia","Florenza","Florette","Flori","Floria","Florida","Florie","Florina","Florinda","Floris","Florri","Florrie","Florry","Flory","Flossi","Flossie","Flossy","Flss","Fran","Francene","Frances","Francesca","Francine","Francisca","Franciska","Francoise","Francyne","Frank","Frankie","Franky","Franni","Frannie","Franny","Frayda","Fred","Freda","Freddi","Freddie","Freddy","Fredelia","Frederica","Fredericka","Frederique","Fredi","Fredia","Fredra","Fredrika","Freida","Frieda","Friederike","Fulvia","Gabbey","Gabbi","Gabbie","Gabey","Gabi","Gabie","Gabriel","Gabriela","Gabriell","Gabriella","Gabrielle","Gabriellia","Gabrila","Gaby","Gae","Gael","Gail","Gale","Gale","Galina","Garland","Garnet","Garnette","Gates","Gavra","Gavrielle","Gay","Gaye","Gayel","Gayla","Gayle","Gayleen","Gaylene","Gaynor","Gelya","Gena","Gene","Geneva","Genevieve","Genevra","Genia","Genna","Genni","Gennie","Gennifer","Genny","Genovera","Genvieve","George","Georgeanna","Georgeanne","Georgena","Georgeta","Georgetta","Georgette","Georgia","Georgiana","Georgianna","Georgianne","Georgie","Georgina","Georgine","Geralda","Geraldine","Gerda","Gerhardine","Geri","Gerianna","Gerianne","Gerladina","Germain","Germaine","Germana","Gerri","Gerrie","Gerrilee","Gerry","Gert","Gerta","Gerti","Gertie","Gertrud","Gertruda","Gertrude","Gertrudis","Gerty","Giacinta","Giana","Gianina","Gianna","Gigi","Gilberta","Gilberte","Gilbertina","Gilbertine","Gilda","Gilemette","Gill","Gillan","Gilli","Gillian","Gillie","Gilligan","Gilly","Gina","Ginelle","Ginevra","Ginger","Ginni","Ginnie","Ginnifer","Ginny","Giorgia","Giovanna","Gipsy","Giralda","Gisela","Gisele","Gisella","Giselle","Giuditta","Giulia","Giulietta","Giustina","Gizela","Glad","Gladi","Gladys","Gleda","Glen","Glenda","Glenine","Glenn","Glenna","Glennie","Glennis","Glori","Gloria","Gloriana","Gloriane","Glory","Glyn","Glynda","Glynis","Glynnis","Gnni","Godiva","Golda","Goldarina","Goldi","Goldia","Goldie","Goldina","Goldy","Grace","Gracia","Gracie","Grata","Gratia","Gratiana","Gray","Grayce","Grazia","Greer","Greta","Gretal","Gretchen","Grete","Gretel","Grethel","Gretna","Gretta","Grier","Griselda","Grissel","Guendolen","Guenevere","Guenna","Guglielma","Gui","Guillema","Guillemette","Guinevere","Guinna","Gunilla","Gus","Gusella","Gussi","Gussie","Gussy","Gusta","Gusti","Gustie","Gusty","Gwen","Gwendolen","Gwendolin","Gwendolyn","Gweneth","Gwenette","Gwenneth","Gwenni","Gwennie","Gwenny","Gwenora","Gwenore","Gwyn","Gwyneth","Gwynne","Gypsy","Hadria","Hailee","Haily","Haleigh","Halette","Haley","Hali","Halie","Halimeda","Halley","Halli","Hallie","Hally","Hana","Hanna","Hannah","Hanni","Hannie","Hannis","Hanny","Happy","Harlene","Harley","Harli","Harlie","Harmonia","Harmonie","Harmony","Harri","Harrie","Harriet","Harriett","Harrietta","Harriette","Harriot","Harriott","Hatti","Hattie","Hatty","Hayley","Hazel","Heath","Heather","Heda","Hedda","Heddi","Heddie","Hedi","Hedvig","Hedvige","Hedwig","Hedwiga","Hedy","Heida","Heidi","Heidie","Helaina","Helaine","Helen","Helen-Elizabeth","Helena","Helene","Helenka","Helga","Helge","Helli","Heloise","Helsa","Helyn","Hendrika","Henka","Henrie","Henrieta","Henrietta","Henriette","Henryetta","Hephzibah","Hermia","Hermina","Hermine","Herminia","Hermione","Herta","Hertha","Hester","Hesther","Hestia","Hetti","Hettie","Hetty","Hilary","Hilda","Hildagard","Hildagarde","Hilde","Hildegaard","Hildegarde","Hildy","Hillary","Hilliary","Hinda","Holli","Hollie","Holly","Holly-Anne","Hollyanne","Honey","Honor","Honoria","Hope","Horatia","Hortense","Hortensia","Hulda","Hyacinth","Hyacintha","Hyacinthe","Hyacinthia","Hyacinthie","Hynda","Ianthe","Ibbie","Ibby","Ida","Idalia","Idalina","Idaline","Idell","Idelle","Idette","Ileana","Ileane","Ilene","Ilise","Ilka","Illa","Ilsa","Ilse","Ilysa","Ilyse","Ilyssa","Imelda","Imogen","Imogene","Imojean","Ina","Indira","Ines","Inesita","Inessa","Inez","Inga","Ingaberg","Ingaborg","Inge","Ingeberg","Ingeborg","Inger","Ingrid","Ingunna","Inna","Iolande","Iolanthe","Iona","Iormina","Ira","Irena","Irene","Irina","Iris","Irita","Irma","Isa","Isabel","Isabelita","Isabella","Isabelle","Isadora","Isahella","Iseabal","Isidora","Isis","Isobel","Issi","Issie","Issy","Ivett","Ivette","Ivie","Ivonne","Ivory","Ivy","Izabel","Jacenta","Jacinda","Jacinta","Jacintha","Jacinthe","Jackelyn","Jacki","Jackie","Jacklin","Jacklyn","Jackquelin","Jackqueline","Jacky","Jaclin","Jaclyn","Jacquelin","Jacqueline","Jacquelyn","Jacquelynn","Jacquenetta","Jacquenette","Jacquetta","Jacquette","Jacqui","Jacquie","Jacynth","Jada","Jade","Jaime","Jaimie","Jaine","Jami","Jamie","Jamima","Jammie","Jan","Jana","Janaya","Janaye","Jandy","Jane","Janean","Janeczka","Janeen","Janel","Janela","Janella","Janelle","Janene","Janenna","Janessa","Janet","Janeta","Janetta","Janette","Janeva","Janey","Jania","Janice","Janie","Janifer","Janina","Janine","Janis","Janith","Janka","Janna","Jannel","Jannelle","Janot","Jany","Jaquelin","Jaquelyn","Jaquenetta","Jaquenette","Jaquith","Jasmin","Jasmina","Jasmine","Jayme","Jaymee","Jayne","Jaynell","Jazmin","Jean","Jeana","Jeane","Jeanelle","Jeanette","Jeanie","Jeanine","Jeanna","Jeanne","Jeannette","Jeannie","Jeannine","Jehanna","Jelene","Jemie","Jemima","Jemimah","Jemmie","Jemmy","Jen","Jena","Jenda","Jenelle","Jeni","Jenica","Jeniece","Jenifer","Jeniffer","Jenilee","Jenine","Jenn","Jenna","Jennee","Jennette","Jenni","Jennica","Jennie","Jennifer","Jennilee","Jennine","Jenny","Jeralee","Jere","Jeri","Jermaine","Jerrie","Jerrilee","Jerrilyn","Jerrine","Jerry","Jerrylee","Jess","Jessa","Jessalin","Jessalyn","Jessamine","Jessamyn","Jesse","Jesselyn","Jessi","Jessica","Jessie","Jessika","Jessy","Jewel","Jewell","Jewelle","Jill","Jillana","Jillane","Jillayne","Jilleen","Jillene","Jilli","Jillian","Jillie","Jilly","Jinny","Jo","Jo Ann","Jo-Ann","Jo-Anne","Joan","Joana","Joane","Joanie","Joann","Joanna","Joanne","Joannes","Jobey","Jobi","Jobie","Jobina","Joby","Jobye","Jobyna","Jocelin","Joceline","Jocelyn","Jocelyne","Jodee","Jodi","Jodie","Jody","Joeann","Joela","Joelie","Joell","Joella","Joelle","Joellen","Joelly","Joellyn","Joelynn","Joete","Joey","Johanna","Johannah","Johna","Johnath","Johnette","Johnna","Joice","Jojo","Jolee","Joleen","Jolene","Joletta","Joli","Jolie","Joline","Joly","Jolyn","Jolynn","Jonell","Joni","Jonie","Jonis","Jordain","Jordan","Jordana","Jordanna","Jorey","Jori","Jorie","Jorrie","Jorry","Joscelin","Josee","Josefa","Josefina","Josepha","Josephina","Josephine","Josey","Josi","Josie","Josselyn","Josy","Jourdan","Joy","Joya","Joyan","Joyann","Joyce","Joycelin","Joye","Jsandye","Juana","Juanita","Judi","Judie","Judith","Juditha","Judy","Judye","Juieta","Julee","Juli","Julia","Juliana","Juliane","Juliann","Julianna","Julianne","Julie","Julienne","Juliet","Julieta","Julietta","Juliette","Julina","Juline","Julissa","Julita","June","Junette","Junia","Junie","Junina","Justina","Justine","Justinn","Jyoti","Kacey","Kacie","Kacy","Kaela","Kai","Kaia","Kaila","Kaile","Kailey","Kaitlin","Kaitlyn","Kaitlynn","Kaja","Kakalina","Kala","Kaleena","Kali","Kalie","Kalila","Kalina","Kalinda","Kalindi","Kalli","Kally","Kameko","Kamila","Kamilah","Kamillah","Kandace","Kandy","Kania","Kanya","Kara","Kara-Lynn","Karalee","Karalynn","Kare","Karee","Karel","Karen","Karena","Kari","Karia","Karie","Karil","Karilynn","Karin","Karina","Karine","Kariotta","Karisa","Karissa","Karita","Karla","Karlee","Karleen","Karlen","Karlene","Karlie","Karlotta","Karlotte","Karly","Karlyn","Karmen","Karna","Karol","Karola","Karole","Karolina","Karoline","Karoly","Karon","Karrah","Karrie","Karry","Kary","Karyl","Karylin","Karyn","Kasey","Kass","Kassandra","Kassey","Kassi","Kassia","Kassie","Kat","Kata","Katalin","Kate","Katee","Katerina","Katerine","Katey","Kath","Katha","Katharina","Katharine","Katharyn","Kathe","Katherina","Katherine","Katheryn","Kathi","Kathie","Kathleen","Kathlin","Kathrine","Kathryn","Kathryne","Kathy","Kathye","Kati","Katie","Katina","Katine","Katinka","Katleen","Katlin","Katrina","Katrine","Katrinka","Katti","Kattie","Katuscha","Katusha","Katy","Katya","Kay","Kaycee","Kaye","Kayla","Kayle","Kaylee","Kayley","Kaylil","Kaylyn","Keeley","Keelia","Keely","Kelcey","Kelci","Kelcie","Kelcy","Kelila","Kellen","Kelley","Kelli","Kellia","Kellie","Kellina","Kellsie","Kelly","Kellyann","Kelsey","Kelsi","Kelsy","Kendra","Kendre","Kenna","Keri","Keriann","Kerianne","Kerri","Kerrie","Kerrill","Kerrin","Kerry","Kerstin","Kesley","Keslie","Kessia","Kessiah","Ketti","Kettie","Ketty","Kevina","Kevyn","Ki","Kiah","Kial","Kiele","Kiersten","Kikelia","Kiley","Kim","Kimberlee","Kimberley","Kimberli","Kimberly","Kimberlyn","Kimbra","Kimmi","Kimmie","Kimmy","Kinna","Kip","Kipp","Kippie","Kippy","Kira","Kirbee","Kirbie","Kirby","Kiri","Kirsten","Kirsteni","Kirsti","Kirstin","Kirstyn","Kissee","Kissiah","Kissie","Kit","Kitti","Kittie","Kitty","Kizzee","Kizzie","Klara","Klarika","Klarrisa","Konstance","Konstanze","Koo","Kora","Koral","Koralle","Kordula","Kore","Korella","Koren","Koressa","Kori","Korie","Korney","Korrie","Korry","Kris","Krissie","Krissy","Krista","Kristal","Kristan","Kriste","Kristel","Kristen","Kristi","Kristien","Kristin","Kristina","Kristine","Kristy","Kristyn","Krysta","Krystal","Krystalle","Krystle","Krystyna","Kyla","Kyle","Kylen","Kylie","Kylila","Kylynn","Kym","Kynthia","Kyrstin","La Verne","Lacee","Lacey","Lacie","Lacy","Ladonna","Laetitia","Laina","Lainey","Lana","Lanae","Lane","Lanette","Laney","Lani","Lanie","Lanita","Lanna","Lanni","Lanny","Lara","Laraine","Lari","Larina","Larine","Larisa","Larissa","Lark","Laryssa","Latashia","Latia","Latisha","Latrena","Latrina","Laura","Lauraine","Laural","Lauralee","Laure","Lauree","Laureen","Laurel","Laurella","Lauren","Laurena","Laurene","Lauretta","Laurette","Lauri","Laurianne","Laurice","Laurie","Lauryn","Lavena","Laverna","Laverne","Lavina","Lavinia","Lavinie","Layla","Layne","Layney","Lea","Leah","Leandra","Leann","Leanna","Leanor","Leanora","Lebbie","Leda","Lee","Leeann","Leeanne","Leela","Leelah","Leena","Leesa","Leese","Legra","Leia","Leigh","Leigha","Leila","Leilah","Leisha","Lela","Lelah","Leland","Lelia","Lena","Lenee","Lenette","Lenka","Lenna","Lenora","Lenore","Leodora","Leoine","Leola","Leoline","Leona","Leonanie","Leone","Leonelle","Leonie","Leonora","Leonore","Leontine","Leontyne","Leora","Leshia","Lesley","Lesli","Leslie","Lesly","Lesya","Leta","Lethia","Leticia","Letisha","Letitia","Letizia","Letta","Letti","Lettie","Letty","Lexi","Lexie","Lexine","Lexis","Lexy","Leyla","Lezlie","Lia","Lian","Liana","Liane","Lianna","Lianne","Lib","Libbey","Libbi","Libbie","Libby","Licha","Lida","Lidia","Liesa","Lil","Lila","Lilah","Lilas","Lilia","Lilian","Liliane","Lilias","Lilith","Lilla","Lilli","Lillian","Lillis","Lilllie","Lilly","Lily","Lilyan","Lin","Lina","Lind","Linda","Lindi","Lindie","Lindsay","Lindsey","Lindsy","Lindy","Linea","Linell","Linet","Linette","Linn","Linnea","Linnell","Linnet","Linnie","Linzy","Lira","Lisa","Lisabeth","Lisbeth","Lise","Lisetta","Lisette","Lisha","Lishe","Lissa","Lissi","Lissie","Lissy","Lita","Liuka","Liv","Liva","Livia","Livvie","Livvy","Livvyy","Livy","Liz","Liza","Lizabeth","Lizbeth","Lizette","Lizzie","Lizzy","Loella","Lois","Loise","Lola","Loleta","Lolita","Lolly","Lona","Lonee","Loni","Lonna","Lonni","Lonnie","Lora","Lorain","Loraine","Loralee","Loralie","Loralyn","Loree","Loreen","Lorelei","Lorelle","Loren","Lorena","Lorene","Lorenza","Loretta","Lorette","Lori","Loria","Lorianna","Lorianne","Lorie","Lorilee","Lorilyn","Lorinda","Lorine","Lorita","Lorna","Lorne","Lorraine","Lorrayne","Lorri","Lorrie","Lorrin","Lorry","Lory","Lotta","Lotte","Lotti","Lottie","Lotty","Lou","Louella","Louisa","Louise","Louisette","Loutitia","Lu","Luce","Luci","Lucia","Luciana","Lucie","Lucienne","Lucila","Lucilia","Lucille","Lucina","Lucinda","Lucine","Lucita","Lucky","Lucretia","Lucy","Ludovika","Luella","Luelle","Luisa","Luise","Lula","Lulita","Lulu","Lura","Lurette","Lurleen","Lurlene","Lurline","Lusa","Luz","Lyda","Lydia","Lydie","Lyn","Lynda","Lynde","Lyndel","Lyndell","Lyndsay","Lyndsey","Lyndsie","Lyndy","Lynea","Lynelle","Lynett","Lynette","Lynn","Lynna","Lynne","Lynnea","Lynnell","Lynnelle","Lynnet","Lynnett","Lynnette","Lynsey","Lyssa","Mab","Mabel","Mabelle","Mable","Mada","Madalena","Madalyn","Maddalena","Maddi","Maddie","Maddy","Madel","Madelaine","Madeleine","Madelena","Madelene","Madelin","Madelina","Madeline","Madella","Madelle","Madelon","Madelyn","Madge","Madlen","Madlin","Madonna","Mady","Mae","Maegan","Mag","Magda","Magdaia","Magdalen","Magdalena","Magdalene","Maggee","Maggi","Maggie","Maggy","Mahala","Mahalia","Maia","Maible","Maiga","Maighdiln","Mair","Maire","Maisey","Maisie","Maitilde","Mala","Malanie","Malena","Malia","Malina","Malinda","Malinde","Malissa","Malissia","Mallissa","Mallorie","Mallory","Malorie","Malory","Malva","Malvina","Malynda","Mame","Mamie","Manda","Mandi","Mandie","Mandy","Manon","Manya","Mara","Marabel","Marcela","Marcelia","Marcella","Marcelle","Marcellina","Marcelline","Marchelle","Marci","Marcia","Marcie","Marcile","Marcille","Marcy","Mareah","Maren","Marena","Maressa","Marga","Margalit","Margalo","Margaret","Margareta","Margarete","Margaretha","Margarethe","Margaretta","Margarette","Margarita","Margaux","Marge","Margeaux","Margery","Marget","Margette","Margi","Margie","Margit","Margo","Margot","Margret","Marguerite","Margy","Mari","Maria","Mariam","Marian","Mariana","Mariann","Marianna","Marianne","Maribel","Maribelle","Maribeth","Marice","Maridel","Marie","Marie-Ann","Marie-Jeanne","Marieann","Mariejeanne","Mariel","Mariele","Marielle","Mariellen","Marietta","Mariette","Marigold","Marijo","Marika","Marilee","Marilin","Marillin","Marilyn","Marin","Marina","Marinna","Marion","Mariquilla","Maris","Marisa","Mariska","Marissa","Marita","Maritsa","Mariya","Marj","Marja","Marje","Marji","Marjie","Marjorie","Marjory","Marjy","Marketa","Marla","Marlane","Marleah","Marlee","Marleen","Marlena","Marlene","Marley","Marlie","Marline","Marlo","Marlyn","Marna","Marne","Marney","Marni","Marnia","Marnie","Marquita","Marrilee","Marris","Marrissa","Marsha","Marsiella","Marta","Martelle","Martguerita","Martha","Marthe","Marthena","Marti","Martica","Martie","Martina","Martita","Marty","Martynne","Mary","Marya","Maryann","Maryanna","Maryanne","Marybelle","Marybeth","Maryellen","Maryjane","Maryjo","Maryl","Marylee","Marylin","Marylinda","Marylou","Marylynne","Maryrose","Marys","Marysa","Masha","Matelda","Mathilda","Mathilde","Matilda","Matilde","Matti","Mattie","Matty","Maud","Maude","Maudie","Maura","Maure","Maureen","Maureene","Maurene","Maurine","Maurise","Maurita","Maurizia","Mavis","Mavra","Max","Maxi","Maxie","Maxine","Maxy","May","Maybelle","Maye","Mead","Meade","Meagan","Meaghan","Meara","Mechelle","Meg","Megan","Megen","Meggi","Meggie","Meggy","Meghan","Meghann","Mehetabel","Mei","Mel","Mela","Melamie","Melania","Melanie","Melantha","Melany","Melba","Melesa","Melessa","Melicent","Melina","Melinda","Melinde","Melisa","Melisande","Melisandra","Melisenda","Melisent","Melissa","Melisse","Melita","Melitta","Mella","Melli","Mellicent","Mellie","Mellisa","Mellisent","Melloney","Melly","Melodee","Melodie","Melody","Melonie","Melony","Melosa","Melva","Mercedes","Merci","Mercie","Mercy","Meredith","Meredithe","Meridel","Meridith","Meriel","Merilee","Merilyn","Meris","Merissa","Merl","Merla","Merle","Merlina","Merline","Merna","Merola","Merralee","Merridie","Merrie","Merrielle","Merrile","Merrilee","Merrili","Merrill","Merrily","Merry","Mersey","Meryl","Meta","Mia","Micaela","Michaela","Michaelina","Michaeline","Michaella","Michal","Michel","Michele","Michelina","Micheline","Michell","Michelle","Micki","Mickie","Micky","Midge","Mignon","Mignonne","Miguela","Miguelita","Mikaela","Mil","Mildred","Mildrid","Milena","Milicent","Milissent","Milka","Milli","Millicent","Millie","Millisent","Milly","Milzie","Mimi","Min","Mina","Minda","Mindy","Minerva","Minetta","Minette","Minna","Minnaminnie","Minne","Minni","Minnie","Minnnie","Minny","Minta","Miof Mela","Miquela","Mira","Mirabel","Mirabella","Mirabelle","Miran","Miranda","Mireielle","Mireille","Mirella","Mirelle","Miriam","Mirilla","Mirna","Misha","Missie","Missy","Misti","Misty","Mitzi","Modesta","Modestia","Modestine","Modesty","Moina","Moira","Moll","Mollee","Molli","Mollie","Molly","Mommy","Mona","Monah","Monica","Monika","Monique","Mora","Moreen","Morena","Morgan","Morgana","Morganica","Morganne","Morgen","Moria","Morissa","Morna","Moselle","Moyna","Moyra","Mozelle","Muffin","Mufi","Mufinella","Muire","Mureil","Murial","Muriel","Murielle","Myra","Myrah","Myranda","Myriam","Myrilla","Myrle","Myrlene","Myrna","Myrta","Myrtia","Myrtice","Myrtie","Myrtle","Nada","Nadean","Nadeen","Nadia","Nadine","Nadiya","Nady","Nadya","Nalani","Nan","Nana","Nananne","Nance","Nancee","Nancey","Nanci","Nancie","Nancy","Nanete","Nanette","Nani","Nanice","Nanine","Nannette","Nanni","Nannie","Nanny","Nanon","Naoma","Naomi","Nara","Nari","Nariko","Nat","Nata","Natala","Natalee","Natalie","Natalina","Nataline","Natalya","Natasha","Natassia","Nathalia","Nathalie","Natividad","Natka","Natty","Neala","Neda","Nedda","Nedi","Neely","Neila","Neile","Neilla","Neille","Nelia","Nelie","Nell","Nelle","Nelli","Nellie","Nelly","Nerissa","Nerita","Nert","Nerta","Nerte","Nerti","Nertie","Nerty","Nessa","Nessi","Nessie","Nessy","Nesta","Netta","Netti","Nettie","Nettle","Netty","Nevsa","Neysa","Nichol","Nichole","Nicholle","Nicki","Nickie","Nicky","Nicol","Nicola","Nicole","Nicolea","Nicolette","Nicoli","Nicolina","Nicoline","Nicolle","Nikaniki","Nike","Niki","Nikki","Nikkie","Nikoletta","Nikolia","Nina","Ninetta","Ninette","Ninnetta","Ninnette","Ninon","Nissa","Nisse","Nissie","Nissy","Nita","Nixie","Noami","Noel","Noelani","Noell","Noella","Noelle","Noellyn","Noelyn","Noemi","Nola","Nolana","Nolie","Nollie","Nomi","Nona","Nonah","Noni","Nonie","Nonna","Nonnah","Nora","Norah","Norean","Noreen","Norene","Norina","Norine","Norma","Norri","Norrie","Norry","Novelia","Nydia","Nyssa","Octavia","Odele","Odelia","Odelinda","Odella","Odelle","Odessa","Odetta","Odette","Odilia","Odille","Ofelia","Ofella","Ofilia","Ola","Olenka","Olga","Olia","Olimpia","Olive","Olivette","Olivia","Olivie","Oliy","Ollie","Olly","Olva","Olwen","Olympe","Olympia","Olympie","Ondrea","Oneida","Onida","Oona","Opal","Opalina","Opaline","Ophelia","Ophelie","Ora","Oralee","Oralia","Oralie","Oralla","Oralle","Orel","Orelee","Orelia","Orelie","Orella","Orelle","Oriana","Orly","Orsa","Orsola","Ortensia","Otha","Othelia","Othella","Othilia","Othilie","Ottilie","Page","Paige","Paloma","Pam","Pamela","Pamelina","Pamella","Pammi","Pammie","Pammy","Pandora","Pansie","Pansy","Paola","Paolina","Papagena","Pat","Patience","Patrica","Patrice","Patricia","Patrizia","Patsy","Patti","Pattie","Patty","Paula","Paule","Pauletta","Paulette","Pauli","Paulie","Paulina","Pauline","Paulita","Pauly","Pavia","Pavla","Pearl","Pearla","Pearle","Pearline","Peg","Pegeen","Peggi","Peggie","Peggy","Pen","Penelopa","Penelope","Penni","Pennie","Penny","Pepi","Pepita","Peri","Peria","Perl","Perla","Perle","Perri","Perrine","Perry","Persis","Pet","Peta","Petra","Petrina","Petronella","Petronia","Petronilla","Petronille","Petunia","Phaedra","Phaidra","Phebe","Phedra","Phelia","Phil","Philipa","Philippa","Philippe","Philippine","Philis","Phillida","Phillie","Phillis","Philly","Philomena","Phoebe","Phylis","Phyllida","Phyllis","Phyllys","Phylys","Pia","Pier","Pierette","Pierrette","Pietra","Piper","Pippa","Pippy","Polly","Pollyanna","Pooh","Poppy","Portia","Pris","Prisca","Priscella","Priscilla","Prissie","Pru","Prudence","Prudi","Prudy","Prue","Queenie","Quentin","Querida","Quinn","Quinta","Quintana","Quintilla","Quintina","Rachael","Rachel","Rachele","Rachelle","Rae","Raeann","Raf","Rafa","Rafaela","Rafaelia","Rafaelita","Rahal","Rahel","Raina","Raine","Rakel","Ralina","Ramona","Ramonda","Rana","Randa","Randee","Randene","Randi","Randie","Randy","Ranee","Rani","Rania","Ranice","Ranique","Ranna","Raphaela","Raquel","Raquela","Rasia","Rasla","Raven","Ray","Raychel","Raye","Rayna","Raynell","Rayshell","Rea","Reba","Rebbecca","Rebe","Rebeca","Rebecca","Rebecka","Rebeka","Rebekah","Rebekkah","Ree","Reeba","Reena","Reeta","Reeva","Regan","Reggi","Reggie","Regina","Regine","Reiko","Reina","Reine","Remy","Rena","Renae","Renata","Renate","Rene","Renee","Renell","Renelle","Renie","Rennie","Reta","Retha","Revkah","Rey","Reyna","Rhea","Rheba","Rheta","Rhetta","Rhiamon","Rhianna","Rhianon","Rhoda","Rhodia","Rhodie","Rhody","Rhona","Rhonda","Riane","Riannon","Rianon","Rica","Ricca","Rici","Ricki","Rickie","Ricky","Riki","Rikki","Rina","Risa","Rita","Riva","Rivalee","Rivi","Rivkah","Rivy","Roana","Roanna","Roanne","Robbi","Robbie","Robbin","Robby","Robbyn","Robena","Robenia","Roberta","Robin","Robina","Robinet","Robinett","Robinetta","Robinette","Robinia","Roby","Robyn","Roch","Rochell","Rochella","Rochelle","Rochette","Roda","Rodi","Rodie","Rodina","Rois","Romola","Romona","Romonda","Romy","Rona","Ronalda","Ronda","Ronica","Ronna","Ronni","Ronnica","Ronnie","Ronny","Roobbie","Rora","Rori","Rorie","Rory","Ros","Rosa","Rosabel","Rosabella","Rosabelle","Rosaleen","Rosalia","Rosalie","Rosalind","Rosalinda","Rosalinde","Rosaline","Rosalyn","Rosalynd","Rosamond","Rosamund","Rosana","Rosanna","Rosanne","Rose","Roseann","Roseanna","Roseanne","Roselia","Roselin","Roseline","Rosella","Roselle","Rosemaria","Rosemarie","Rosemary","Rosemonde","Rosene","Rosetta","Rosette","Roshelle","Rosie","Rosina","Rosita","Roslyn","Rosmunda","Rosy","Row","Rowe","Rowena","Roxana","Roxane","Roxanna","Roxanne","Roxi","Roxie","Roxine","Roxy","Roz","Rozalie","Rozalin","Rozamond","Rozanna","Rozanne","Roze","Rozele","Rozella","Rozelle","Rozina","Rubetta","Rubi","Rubia","Rubie","Rubina","Ruby","Ruperta","Ruth","Ruthann","Ruthanne","Ruthe","Ruthi","Ruthie","Ruthy","Ryann","Rycca","Saba","Sabina","Sabine","Sabra","Sabrina","Sacha","Sada","Sadella","Sadie","Sadye","Saidee","Sal","Salaidh","Sallee","Salli","Sallie","Sally","Sallyann","Sallyanne","Saloma","Salome","Salomi","Sam","Samantha","Samara","Samaria","Sammy","Sande","Sandi","Sandie","Sandra","Sandy","Sandye","Sapphira","Sapphire","Sara","Sara-Ann","Saraann","Sarah","Sarajane","Saree","Sarena","Sarene","Sarette","Sari","Sarina","Sarine","Sarita","Sascha","Sasha","Sashenka","Saudra","Saundra","Savina","Sayre","Scarlet","Scarlett","Sean","Seana","Seka","Sela","Selena","Selene","Selestina","Selia","Selie","Selina","Selinda","Seline","Sella","Selle","Selma","Sena","Sephira","Serena","Serene","Shae","Shaina","Shaine","Shalna","Shalne","Shana","Shanda","Shandee","Shandeigh","Shandie","Shandra","Shandy","Shane","Shani","Shanie","Shanna","Shannah","Shannen","Shannon","Shanon","Shanta","Shantee","Shara","Sharai","Shari","Sharia","Sharity","Sharl","Sharla","Sharleen","Sharlene","Sharline","Sharon","Sharona","Sharron","Sharyl","Shaun","Shauna","Shawn","Shawna","Shawnee","Shay","Shayla","Shaylah","Shaylyn","Shaylynn","Shayna","Shayne","Shea","Sheba","Sheela","Sheelagh","Sheelah","Sheena","Sheeree","Sheila","Sheila-Kathryn","Sheilah","Shel","Shela","Shelagh","Shelba","Shelbi","Shelby","Shelia","Shell","Shelley","Shelli","Shellie","Shelly","Shena","Sher","Sheree","Sheri","Sherie","Sherill","Sherilyn","Sherline","Sherri","Sherrie","Sherry","Sherye","Sheryl","Shina","Shir","Shirl","Shirlee","Shirleen","Shirlene","Shirley","Shirline","Shoshana","Shoshanna","Siana","Sianna","Sib","Sibbie","Sibby","Sibeal","Sibel","Sibella","Sibelle","Sibilla","Sibley","Sibyl","Sibylla","Sibylle","Sidoney","Sidonia","Sidonnie","Sigrid","Sile","Sileas","Silva","Silvana","Silvia","Silvie","Simona","Simone","Simonette","Simonne","Sindee","Siobhan","Sioux","Siouxie","Sisely","Sisile","Sissie","Sissy","Siusan","Sofia","Sofie","Sondra","Sonia","Sonja","Sonni","Sonnie","Sonnnie","Sonny","Sonya","Sophey","Sophi","Sophia","Sophie","Sophronia","Sorcha","Sosanna","Stace","Stacee","Stacey","Staci","Stacia","Stacie","Stacy","Stafani","Star","Starla","Starlene","Starlin","Starr","Stefa","Stefania","Stefanie","Steffane","Steffi","Steffie","Stella","Stepha","Stephana","Stephani","Stephanie","Stephannie","Stephenie","Stephi","Stephie","Stephine","Stesha","Stevana","Stevena","Stoddard","Storm","Stormi","Stormie","Stormy","Sue","Suellen","Sukey","Suki","Sula","Sunny","Sunshine","Susan","Susana","Susanetta","Susann","Susanna","Susannah","Susanne","Susette","Susi","Susie","Susy","Suzann","Suzanna","Suzanne","Suzette","Suzi","Suzie","Suzy","Sybil","Sybila","Sybilla","Sybille","Sybyl","Sydel","Sydelle","Sydney","Sylvia","Tabatha","Tabbatha","Tabbi","Tabbie","Tabbitha","Tabby","Tabina","Tabitha","Taffy","Talia","Tallia","Tallie","Tallou","Tallulah","Tally","Talya","Talyah","Tamar","Tamara","Tamarah","Tamarra","Tamera","Tami","Tamiko","Tamma","Tammara","Tammi","Tammie","Tammy","Tamqrah","Tamra","Tana","Tandi","Tandie","Tandy","Tanhya","Tani","Tania","Tanitansy","Tansy","Tanya","Tara","Tarah","Tarra","Tarrah","Taryn","Tasha","Tasia","Tate","Tatiana","Tatiania","Tatum","Tawnya","Tawsha","Ted","Tedda","Teddi","Teddie","Teddy","Tedi","Tedra","Teena","TEirtza","Teodora","Tera","Teresa","Terese","Teresina","Teresita","Teressa","Teri","Teriann","Terra","Terri","Terrie","Terrijo","Terry","Terrye","Tersina","Terza","Tess","Tessa","Tessi","Tessie","Tessy","Thalia","Thea","Theadora","Theda","Thekla","Thelma","Theo","Theodora","Theodosia","Theresa","Therese","Theresina","Theresita","Theressa","Therine","Thia","Thomasa","Thomasin","Thomasina","Thomasine","Tiena","Tierney","Tiertza","Tiff","Tiffani","Tiffanie","Tiffany","Tiffi","Tiffie","Tiffy","Tilda","Tildi","Tildie","Tildy","Tillie","Tilly","Tim","Timi","Timmi","Timmie","Timmy","Timothea","Tina","Tine","Tiphani","Tiphanie","Tiphany","Tish","Tisha","Tobe","Tobey","Tobi","Toby","Tobye","Toinette","Toma","Tomasina","Tomasine","Tomi","Tommi","Tommie","Tommy","Toni","Tonia","Tonie","Tony","Tonya","Tonye","Tootsie","Torey","Tori","Torie","Torrie","Tory","Tova","Tove","Tracee","Tracey","Traci","Tracie","Tracy","Trenna","Tresa","Trescha","Tressa","Tricia","Trina","Trish","Trisha","Trista","Trix","Trixi","Trixie","Trixy","Truda","Trude","Trudey","Trudi","Trudie","Trudy","Trula","Tuesday","Twila","Twyla","Tybi","Tybie","Tyne","Ula","Ulla","Ulrica","Ulrika","Ulrikaumeko","Ulrike","Umeko","Una","Ursa","Ursala","Ursola","Ursula","Ursulina","Ursuline","Uta","Val","Valaree","Valaria","Vale","Valeda","Valencia","Valene","Valenka","Valentia","Valentina","Valentine","Valera","Valeria","Valerie","Valery","Valerye","Valida","Valina","Valli","Vallie","Vally","Valma","Valry","Van","Vanda","Vanessa","Vania","Vanna","Vanni","Vannie","Vanny","Vanya","Veda","Velma","Velvet","Venita","Venus","Vera","Veradis","Vere","Verena","Verene","Veriee","Verile","Verina","Verine","Verla","Verna","Vernice","Veronica","Veronika","Veronike","Veronique","Vevay","Vi","Vicki","Vickie","Vicky","Victoria","Vida","Viki","Vikki","Vikky","Vilhelmina","Vilma","Vin","Vina","Vinita","Vinni","Vinnie","Vinny","Viola","Violante","Viole","Violet","Violetta","Violette","Virgie","Virgina","Virginia","Virginie","Vita","Vitia","Vitoria","Vittoria","Viv","Viva","Vivi","Vivia","Vivian","Viviana","Vivianna","Vivianne","Vivie","Vivien","Viviene","Vivienne","Viviyan","Vivyan","Vivyanne","Vonni","Vonnie","Vonny","Vyky","Wallie","Wallis","Walliw","Wally","Waly","Wanda","Wandie","Wandis","Waneta","Wanids","Wenda","Wendeline","Wendi","Wendie","Wendy","Wendye","Wenona","Wenonah","Whitney","Wileen","Wilhelmina","Wilhelmine","Wilie","Willa","Willabella","Willamina","Willetta","Willette","Willi","Willie","Willow","Willy","Willyt","Wilma","Wilmette","Wilona","Wilone","Wilow","Windy","Wini","Winifred","Winna","Winnah","Winne","Winni","Winnie","Winnifred","Winny","Winona","Winonah","Wren","Wrennie","Wylma","Wynn","Wynne","Wynnie","Wynny","Xaviera","Xena","Xenia","Xylia","Xylina","Yalonda","Yasmeen","Yasmin","Yelena","Yetta","Yettie","Yetty","Yevette","Ynes","Ynez","Yoko","Yolanda","Yolande","Yolane","Yolanthe","Yoshi","Yoshiko","Yovonnda","Ysabel","Yvette","Yvonne","Zabrina","Zahara","Zandra","Zaneta","Zara","Zarah","Zaria","Zarla","Zea","Zelda","Zelma","Zena","Zenia","Zia","Zilvia","Zita","Zitella","Zoe","Zola","Zonda","Zondra","Zonnya","Zora","Zorah","Zorana","Zorina","Zorine","Zsa Zsa","Zsazsa","Zulema","Zuzana"]'
        ),
        E = () => {
          let e = (0, s.useRouter)(),
            { isLoggedIn: a, logout: i, user: r } = (0, t.a)(),
            [c, h] = (0, l.useState)("jogar"),
            [u, y] = (0, l.useState)("Grupo"),
            [b, g] = (0, l.useState)([]),
            [p, E] = (0, l.useState)(["1\xb0"]),
            [R, B] = (0, l.useState)(""),
            [G, K] = (0, l.useState)(""),
            [w, T] = (0, l.useState)(""),
            [k, P] = (0, l.useState)(""),
            [F, z] = (0, l.useState)(""),
            [V, H] = (0, l.useState)(""),
            [I, O] = (0, l.useState)(1),
            [W, q] = (0, l.useState)("R$ ".concat(I.toFixed(2))),
            [Z, U] = (0, l.useState)(0),
            [$, Q] = (0, l.useState)([]),
            [Y, _] = (0, l.useState)(!1),
            X = (0, l.useRef)(null),
            [ee, ea] = (0, l.useState)(0),
            [ei, en] = (0, l.useState)(!1),
            [el, er] = (0, l.useState)(null),
            [et, es] = (0, l.useState)(!1),
            [eo, ed] = (0, l.useState)(""),
            [ec, em] = (0, l.useState)([]),
            [eh, eu] = (0, l.useState)(null),
            [ey, ex] = (0, l.useState)(null);
          (0, l.useEffect)(() => {
            "Passe Vai-Vem" === u
              ? E(["1\xb0", "2\xb0"])
              : "Dupla de Grupo" === u ||
                "Quadra de Grupo" === u ||
                "Quina de Grupo" === u ||
                "Duque de Dezena" === u ||
                "Terno de Dezena" === u
              ? E(["1\xb0", "2\xb0", "3\xb0", "4\xb0", "5\xb0"])
              : "Terno de Grupo" === u
              ? E(["1\xb0", "2\xb0", "3\xb0"])
              : E(["1\xb0"]),
              g([]);
          }, [u]),
            (0, l.useEffect)(
              () => (
                et || document.addEventListener("mousedown", eb),
                () => {
                  document.removeEventListener("mousedown", eb);
                }
              ),
              [et]
            );
          let eb = (e) => {
              et || !X.current || X.current.contains(e.target) || _(!1);
            },
            eg = () => {
              if (Z > 2e4) return !0;
              if ("Grupo" === u) return !(b.length > 0 && p.length > 0);
              if ("Milhar" === u) return !(4 === R.length && p.length > 0);
              if ("Centena" === u) return !(3 === G.length && p.length > 0);
              if ("Dezena" === u) return !(2 === w.length && p.length > 0);
              if ("Unidade" === u) return !(1 === k.length && p.length > 0);
              if ("Duque de Dezena" === u)
                return !(4 === F.length && p.length > 0);
              if ("Terno de Dezena" === u)
                return !(6 === V.length && p.length > 0);
              else if ("Passe Vai-Vem" === u)
                return !(b.length >= 2 && p.length > 0);
              else if ("Dupla de Grupo" === u)
                return !(b.length >= 2 && p.length > 0);
              else if ("Terno de Grupo" === u)
                return !(b.length >= 3 && p.length > 0);
              else if ("Quadra de Grupo" === u)
                return !(b.length >= 4 && p.length > 0);
              else if ("Quina de Grupo" === u)
                return !(b.length >= 5 && p.length > 0);
              else return !0;
            },
            ep = [
              "1\xb0",
              "2\xb0",
              "3\xb0",
              "4\xb0",
              "5\xb0",
              "6\xb0",
              "7\xb0",
            ],
            eM = [
              "Grupo",
              "Milhar",
              "Centena",
              "Dezena",
              "Unidade",
              "Passe Vai-Vem",
              "Dupla de Grupo",
              "Terno de Grupo",
              "Quadra de Grupo",
              "Quina de Grupo",
              "Duque de Dezena",
              "Terno de Dezena",
            ];
          (0, l.useEffect)(() => {
            let e;
            "Milhar" === u
              ? ((e = d.xy[p.length - 1] * I),
                7 === p.length && E((e) => e.slice(0, 6)))
              : "Centena" === u
              ? (e = d.kv[p.length - 1] * I)
              : "Dezena" === u
              ? (e = d.fq[p.length - 1] * I)
              : "Unidade" === u
              ? (e = d.ls[p.length - 1] * I)
              : "Grupo" === u
              ? (e = d._K[p.length - 1] * I)
              : "Passe Vai-Vem" === u
              ? 5 === p.length
                ? (e = d.DV * I)
                : 2 === p.length && (e = d.$R * I)
              : "Dupla de Grupo" === u
              ? 5 === p.length && (e = d.Jz * I)
              : "Terno de Grupo" === u
              ? 3 === p.length
                ? (e = d.a$ * I)
                : 5 === p.length && (e = d.fn * I)
              : "Quadra de Grupo" === u
              ? 5 === p.length && (e = d.Jr * I)
              : "Quina de Grupo" === u
              ? 5 === p.length && (e = d.mX * I)
              : "Duque de Dezena" === u
              ? 5 === p.length && (e = d.zX * I)
              : "Terno de Dezena" === u && 5 === p.length && (e = d.rI * I),
              U(e || 0);
          }, [p, I, u]),
            (0, l.useEffect)(() => {
              let a = localStorage.getItem("activeTab"),
                i = e.query.tab;
              i ? h(i) : a && h(a);
            }, [e.query]);
          let eC = async (e) => {
            try {
              let a = new Date(),
                i = String(a.getDate()).padStart(2, "0"),
                n = String(a.getMonth() + 1).padStart(2, "0"),
                l = a.getFullYear(),
                r = "".concat(i, "/").concat(n, "/").concat(l),
                t = await o.Z.get(
                  "".concat(M.Z.apiUrl, "/api/games/jogodobicho/world-results"),
                  { params: { date: r, state: e } }
                ),
                s = t.data
                  .filter((e) => e.empty)
                  .map((a) => ({
                    time: a.time,
                    timeFormatted: (0, d.UE)(a.time),
                    lottery: a.lottery,
                    state: e,
                  }));
              em(s), eu(s[0] || null);
            } catch (e) {
              console.error(e);
            }
          };
          (0, l.useEffect)(() => {
            document.body.style.overflow = Y ? "hidden" : "auto";
          }, [Y]);
          let eA = (e) => {
            let a = $.slice();
            a.splice(e, 1), Q(a);
          };
          (0, l.useEffect)(() => {
            let e = $.reduce((e, a) => e + a.betValue, 0);
            ea(e);
          }, [$]);
          let eN = (e) => {
            let a = [];
            switch (e) {
              case "1\xb0 ao 2\xb0 Pr\xeamio":
                a = ["1\xb0", "2\xb0"];
                break;
              case "1\xb0 ao 3\xb0 Pr\xeamio":
                a = ["1\xb0", "2\xb0", "3\xb0"];
                break;
              case "1\xb0 ao 5\xb0 Pr\xeamio":
                a = ["1\xb0", "2\xb0", "3\xb0", "4\xb0", "5\xb0"];
                break;
              default:
                a = [e];
            }
            E((i) => {
              let n = [...i];
              if ("1\xb0 ao 2\xb0 Pr\xeamio" === e) return ["1\xb0", "2\xb0"];
              if ("1\xb0 ao 3\xb0 Pr\xeamio" === e)
                return ["1\xb0", "2\xb0", "3\xb0"];
              if ("1\xb0 ao 5\xb0 Pr\xeamio" === e)
                return ["1\xb0", "2\xb0", "3\xb0", "4\xb0", "5\xb0"];
              if (a.every((e) => n.includes(e)))
                n = n.filter((e) => !a.includes(e));
              else for (let e of a) n.includes(e) || n.push(e);
              return n.sort((e, a) => ep.indexOf(e) - ep.indexOf(a));
            });
          };
          (0, l.useEffect)(() => {
            q("R$ ".concat(I.toFixed(2)));
          }, [I]);
          let ej = async () => {
              try {
                let e = localStorage.getItem("token");
                if (!e) return console.error("Error get user token");
                if (!$.length) return console.error("No games to send");
                let a = $[0].modality;
                if ($.some((e) => e.modality !== a)) {
                  m.Am.error(
                    "Voc\xea n\xe3o pode ter jogos de outras modalidades no carrinho."
                  );
                  return;
                }
                let i = $[0],
                  n = {
                    modality: i.modality,
                    lottery: ei ? "INSTANTANEA" : eh,
                    animals: $.flatMap((e) => e.animals || []),
                    milhares: $.flatMap((e) => e.milhares || []).map((e) =>
                      parseInt(e)
                    ),
                    centenas: $.flatMap((e) => e.centenas || []),
                    dezenas: $.flatMap((e) => e.dezenas || []),
                    unidades: $.flatMap((e) => e.unidades || []).map((e) =>
                      parseInt(e)
                    ),
                    premiums: i.prizes
                      ? i.prizes.map((e) => parseInt(e.slice(0, -1)))
                      : [],
                    value: i.betValue,
                  },
                  l = await fetch(
                    "".concat(M.Z.apiUrl, "/api/games/jogodobicho"),
                    {
                      method: "POST",
                      headers: {
                        "x-auth-token": e,
                        "Content-Type": "application/json",
                      },
                      body: JSON.stringify(n),
                    }
                  ),
                  r = await l.json();
                if (!r.result)
                  return m.Am.error(
                    r.message ? r.message : "Algum erro inesperado ocorreu."
                  );
                Q([]), er(r), es(!0);
              } catch (e) {
                console.error("Erro handleBetGames:", e);
              }
            },
            ef = (e) => {
              h(e), localStorage.setItem("activeTab", e);
            },
            ev = (e, a, i, l) =>
              (0, n.jsx)("input", {
                type: "text",
                maxLength: e,
                value: a,
                onInput: (e) =>
                  (e.target.value = e.target.value.replace(/[^0-9]/g, "")),
                onChange: (e) => i(e.target.value),
                placeholder: l,
                className:
                  "px-2 py-1 text-sm rounded bg-gray-800 text-white outline-none",
              }),
            eD = function (e, a) {
              let i =
                arguments.length > 2 && void 0 !== arguments[2]
                  ? arguments[2]
                  : "w-32";
              return (0, n.jsx)("button", {
                onClick: e,
                className: "ml-2 ".concat(
                  i,
                  " h-7 text-sm rounded bg-gray-800 hover:bg-black text-white outline-none"
                ),
                children: a,
              });
            },
            [eS, eL] = (0, l.useState)([]),
            [eJ, eE] = (0, l.useState)(!1);
          return (
            (0, l.useEffect)(() => {
              let e = () => window.innerWidth < 768;
              eE(e());
              let a = () => {
                eE(e());
              };
              return (
                window.addEventListener("resize", a),
                () => window.removeEventListener("resize", a)
              );
            }, []),
            (0, l.useEffect)(() => {
              let e = () =>
                Array.from({ length: 1 }).map(() => {
                  let e = J[Math.floor(Math.random() * J.length)],
                    a = (0, d.az)(499 * Math.random() + 1),
                    i = eM[Math.floor(Math.random() * eM.length)];
                  return ""
                    .concat(e, " ganhou ")
                    .concat(a, " (")
                    .concat(i, ").");
                });
              eL(e());
              let a = setInterval(() => {
                eL(e());
              }, 1e4);
              return () => clearInterval(a);
            }, []),
            (0, n.jsxs)("main", {
              className: "flex-1 p-10 md:pt-10 md:ml-2",
              children: [
                (0, n.jsxs)("div", {
                  className:
                    "flex flex-col space-y-6 ml-2 md:px-10 md:mt-10 items-center",
                  children: [
                    (0, n.jsx)("div", {
                      className: "w-full overflow-hidden p-1",
                      children: (0, n.jsxs)("div", {
                        className: "flex items-center",
                        children: [
                          (0, n.jsx)("div", {
                            className:
                              "text-white text-xs md:text-sm mr-2 flex-shrink-0",
                            children: "Ganhadores do Dia",
                          }),
                          (0, n.jsx)("div", {
                            className: "flex-1 overflow-hidden",
                            children: (0, n.jsx)("div", {
                              className:
                                "whitespace-nowrap animate-marquee text-xs md:text-sm lg:text-base ".concat(
                                  eJ ? "marquee-container" : ""
                                ),
                              children: eS.map((e, a) =>
                                (0, n.jsx)(
                                  "span",
                                  {
                                    className:
                                      "text-white mx-5 text-xs md:text-sm",
                                    children: e,
                                  },
                                  "".concat(e, "-").concat(a)
                                )
                              ),
                            }),
                          }),
                        ],
                      }),
                    }),
                    (0, n.jsxs)("div", {
                      className:
                        "mt-4 flex justify-center items-center space-x-4 select-none",
                      children: [
                        (0, n.jsx)("div", {
                          onClick: () => ef("jogar"),
                          className: "font-semibold ".concat(
                            "jogar" === c
                              ? "text-green-500 border-b-2 border-green-500"
                              : "text-white hover:text-green-500",
                            " pb-1 cursor-pointer"
                          ),
                          children: "\uD83C\uDFB0 Jogar",
                        }),
                        (0, n.jsx)("div", {
                          onClick: () => ef("resultados"),
                          className: "font-semibold ".concat(
                            "resultados" === c
                              ? "text-green-500 border-b-2 border-green-500"
                              : "text-white hover:text-green-500",
                            " pb-1 cursor-pointer"
                          ),
                          children: "\uD83D\uDDD3️ Resultados",
                        }),
                        a &&
                          (0, n.jsx)("div", {
                            onClick: () => ef("historico"),
                            className: "font-semibold ".concat(
                              "historico" === c
                                ? "text-green-500 border-b-2 border-green-500"
                                : "text-white hover:text-green-500",
                              " pb-1 cursor-pointer"
                            ),
                            children: "\uD83D\uDD50 Hist\xf3rico",
                          }),
                        (0, n.jsx)("div", {
                          onClick: () => ef("cotacao"),
                          className: "font-semibold ".concat(
                            "cotacao" === c
                              ? "text-green-500 border-b-2 border-green-500"
                              : "text-white hover:text-green-500",
                            " pb-1 cursor-pointer"
                          ),
                          children: "\uD83E\uDDFE Cota\xe7\xe3o",
                        }),
                      ],
                    }),
                    (0, n.jsx)("div", {
                      className: "border-t border-gray-300/10 w-full my-1",
                    }),
                    (0, n.jsxs)("div", {
                      className: "w-full mt-4",
                      children: [
                        "jogar" === c &&
                          (0, n.jsxs)(n.Fragment, {
                            children: [
                              (0, n.jsx)("h1", {
                                className: "text-white font-bold text-base",
                                children: "Jogo do Bicho",
                              }),
                              (0, n.jsx)("p", {
                                className: "text-white mb-4 text-sm",
                                children:
                                  "Comece agora mesmo apostando no Jogo do Bicho!",
                              }),
                              (0, n.jsx)("div", {
                                className: "mb-2 mt-5 select-none",
                                children: (0, n.jsxs)("p", {
                                  className: "text-sm",
                                  children: ["Modalidade: ", u],
                                }),
                              }),
                              (0, n.jsx)("div", {
                                className:
                                  "modality-scroll flex overflow-x-auto mb-4 select-none",
                                children: eM.map((e) =>
                                  (0, n.jsx)(
                                    "button",
                                    {
                                      onClick: () => y(e),
                                      className:
                                        "h-10 md:h-12 w-36 md:w-40 px-2 py-1 m-1 text-sm rounded whitespace-nowrap ".concat(
                                          u === e
                                            ? "bg-black border-b-2 border-green-500"
                                            : "bg-gray-800 hover:bg-black",
                                          " text-white"
                                        ),
                                      children: e,
                                    },
                                    e
                                  )
                                ),
                              }),
                              (0, n.jsxs)("div", {
                                className: "mb-2 mt-5 select-none",
                                children: [
                                  "Milhar" === u &&
                                    (0, n.jsxs)("div", {
                                      className: "flex items-center mb-2 mt-5",
                                      children: [
                                        ev(4, R, B, "Digite ou gere a milhar"),
                                        eD(() => {
                                          B(
                                            Math.floor(
                                              1e3 + 9e3 * Math.random()
                                            ).toString()
                                          );
                                        }, "Gerar Milhar"),
                                      ],
                                    }),
                                  "Duque de Dezena" === u &&
                                    (0, n.jsxs)("div", {
                                      className: "mb-5 mt-5",
                                      children: [
                                        (0, n.jsx)("div", {
                                          className: "mb-2 select-none",
                                          children: (0, n.jsxs)("p", {
                                            className: "text-sm",
                                            children: [
                                              "Insira seu jogo: ",
                                              F.substring(0, 2),
                                              "-",
                                              F.substring(2, 4),
                                            ],
                                          }),
                                        }),
                                        (0, n.jsxs)("div", {
                                          className: "flex items-center",
                                          children: [
                                            ev(
                                              4,
                                              F,
                                              z,
                                              "Digite ou gere o Duque de Dezena"
                                            ),
                                            (0, n.jsx)("div", {
                                              className: "ml-2",
                                              children: eD(() => {
                                                z(
                                                  Math.floor(
                                                    1e3 + 9e3 * Math.random()
                                                  ).toString()
                                                );
                                              }, "Gerar Duque"),
                                            }),
                                          ],
                                        }),
                                      ],
                                    }),
                                  "Terno de Dezena" === u &&
                                    (0, n.jsxs)("div", {
                                      className: "mb-5 mt-5",
                                      children: [
                                        (0, n.jsx)("div", {
                                          className: "mb-2 select-none",
                                          children: (0, n.jsxs)("p", {
                                            className: "text-sm",
                                            children: [
                                              "Insira seu jogo: ",
                                              V.substring(0, 2),
                                              "-",
                                              V.substring(2, 4),
                                              "-",
                                              V.substring(4, 6),
                                            ],
                                          }),
                                        }),
                                        (0, n.jsxs)("div", {
                                          className: "flex items-center",
                                          children: [
                                            ev(
                                              6,
                                              V,
                                              H,
                                              "Digite ou gere o Terno de Dezena"
                                            ),
                                            (0, n.jsx)("div", {
                                              className: "ml-2",
                                              children: eD(() => {
                                                H(
                                                  Math.floor(
                                                    1e5 + 9e5 * Math.random()
                                                  ).toString()
                                                );
                                              }, "Gerar Terno"),
                                            }),
                                          ],
                                        }),
                                      ],
                                    }),
                                  ("Centena" === u ||
                                    "Dezena" === u ||
                                    "Unidade" === u) &&
                                    (0, n.jsxs)("div", {
                                      className: "flex items-center mb-2 mt-5",
                                      children: [
                                        ev(
                                          "Centena" === u
                                            ? 3
                                            : "Dezena" === u
                                            ? 2
                                            : 1,
                                          "Centena" === u
                                            ? G
                                            : "Dezena" === u
                                            ? w
                                            : k,
                                          "Centena" === u
                                            ? K
                                            : "Dezena" === u
                                            ? T
                                            : P,
                                          "Digite a ".concat(u.toLowerCase())
                                        ),
                                        "Centena" === u &&
                                          eD(() => {
                                            K(
                                              Math.floor(
                                                100 + 900 * Math.random()
                                              ).toString()
                                            );
                                          }, "Gerar Centena"),
                                        "Dezena" === u &&
                                          eD(() => {
                                            T(
                                              Math.floor(
                                                10 + 90 * Math.random()
                                              ).toString()
                                            );
                                          }, "Gerar Dezena"),
                                        "Unidade" === u &&
                                          eD(() => {
                                            P(
                                              Math.floor(
                                                1 + 9 * Math.random()
                                              ).toString()
                                            );
                                          }, "Gerar Unidade"),
                                      ],
                                    }),
                                  "Grupo" === u &&
                                    (0, n.jsx)(j, {
                                      animals: d.yd,
                                      selectedAnimals: b,
                                      setSelectedAnimals: g,
                                    }),
                                  "Passe Vai-Vem" === u &&
                                    (0, n.jsx)(f, {
                                      animals: d.yd,
                                      selectedAnimals: b,
                                      setSelectedAnimals: g,
                                    }),
                                  "Dupla de Grupo" === u &&
                                    (0, n.jsx)(v, {
                                      animals: d.yd,
                                      selectedAnimals: b,
                                      setSelectedAnimals: g,
                                    }),
                                  "Terno de Grupo" === u &&
                                    (0, n.jsx)(D, {
                                      animals: d.yd,
                                      selectedAnimals: b,
                                      setSelectedAnimals: g,
                                    }),
                                  "Quadra de Grupo" === u &&
                                    (0, n.jsx)(S, {
                                      animals: d.yd,
                                      selectedAnimals: b,
                                      setSelectedAnimals: g,
                                    }),
                                  "Quina de Grupo" === u &&
                                    (0, n.jsx)(L, {
                                      animals: d.yd,
                                      selectedAnimals: b,
                                      setSelectedAnimals: g,
                                    }),
                                ],
                              }),
                              (0, n.jsx)("div", {
                                className: "mb-2 mt-5 select-none",
                                children: (0, n.jsxs)("p", {
                                  className: "text-sm text-white",
                                  children: [
                                    "Selecione os pr\xeamios: ",
                                    p.join(" "),
                                  ],
                                }),
                              }),
                              (0, n.jsx)("div", {
                                className:
                                  "prize-scroll flex overflow-x-auto mb-4 select-none",
                                children:
                                  "Dupla de Grupo" === u ||
                                  "Quadra de Grupo" === u ||
                                  "Quina de Grupo" === u ||
                                  "Duque de Dezena" === u ||
                                  "Terno de Dezena" === u
                                    ? (0, n.jsx)("button", {
                                        onClick: () =>
                                          eN("1\xb0 ao 5\xb0 Pr\xeamio"),
                                        className:
                                          "h-12 px-2 py-1 m-1 text-sm rounded bg-black border-b-2 border-green-500 text-white",
                                        children: "1\xb0 ao 5\xb0 Pr\xeamio",
                                      })
                                    : "Passe Vai-Vem" === u ||
                                      "Terno de Grupo" === u
                                    ? ("Passe Vai-Vem" === u
                                        ? [
                                            "1\xb0 ao 2\xb0 Pr\xeamio",
                                            "1\xb0 ao 5\xb0 Pr\xeamio",
                                          ]
                                        : [
                                            "1\xb0 ao 3\xb0 Pr\xeamio",
                                            "1\xb0 ao 5\xb0 Pr\xeamio",
                                          ]
                                      ).map((e) =>
                                        (0, n.jsx)(
                                          "button",
                                          {
                                            onClick: () => eN(e),
                                            className:
                                              "h-12 px-2 py-1 m-1 text-sm rounded ".concat(
                                                ("1\xb0 ao 2\xb0 Pr\xeamio" ===
                                                  e &&
                                                  p.includes("1\xb0") &&
                                                  p.includes("2\xb0") &&
                                                  2 === p.length) ||
                                                  ("1\xb0 ao 3\xb0 Pr\xeamio" ===
                                                    e &&
                                                    p.includes("1\xb0") &&
                                                    p.includes("2\xb0") &&
                                                    p.includes("3\xb0") &&
                                                    3 === p.length) ||
                                                  ("1\xb0 ao 5\xb0 Pr\xeamio" ===
                                                    e &&
                                                    5 === p.length &&
                                                    [
                                                      "1\xb0",
                                                      "2\xb0",
                                                      "3\xb0",
                                                      "4\xb0",
                                                      "5\xb0",
                                                    ].every((e) =>
                                                      p.includes(e)
                                                    ))
                                                  ? "bg-black border-b-2 border-green-500"
                                                  : "bg-gray-800 hover:bg-black",
                                                " text-white"
                                              ),
                                            children: e,
                                          },
                                          e
                                        )
                                      )
                                    : ep.map((e, a) =>
                                        "Milhar" !== u || a < 6
                                          ? (0, n.jsx)(
                                              "button",
                                              {
                                                onClick: () => eN(e),
                                                className:
                                                  "h-12 px-2 py-1 m-1 text-sm rounded ".concat(
                                                    p.includes(e)
                                                      ? "bg-black border-b-2 border-green-500"
                                                      : "bg-gray-800 hover:bg-black",
                                                    " text-white"
                                                  ),
                                                children: e,
                                              },
                                              e
                                            )
                                          : null
                                      ),
                              }),
                              (0, n.jsxs)("div", {
                                className: "mb-2 mt-5 select-none",
                                children: [
                                  (0, n.jsxs)("p", {
                                    className: "text-sm text-white",
                                    children: [
                                      "Insira o valor da aposta: R$ ",
                                      I.toFixed(2),
                                    ],
                                  }),
                                  (0, n.jsxs)("div", {
                                    className: "flex items-center mb-2 mt-2",
                                    children: [
                                      (0, n.jsx)("button", {
                                        onClick: () =>
                                          O((e) => Math.max(0.5, e - 0.5)),
                                        className:
                                          "w-16 h-7 text-sm rounded bg-gray-800 hover:bg-black text-white",
                                        children: "- 0,50",
                                      }),
                                      (0, n.jsx)("input", {
                                        type: "text",
                                        value: W,
                                        onChange: (e) => {
                                          let a = e.target.value.replace(
                                            /[^\d]/g,
                                            ""
                                          );
                                          "" === a || 0 === parseFloat(a)
                                            ? q("")
                                            : q(
                                                "R$ ".concat(
                                                  (parseFloat(a) / 100).toFixed(
                                                    2
                                                  )
                                                )
                                              );
                                        },
                                        onBlur: () => {
                                          let e =
                                            parseFloat(
                                              W.replace(/[^\d]/g, "")
                                            ) / 100;
                                          !isNaN(e) && e >= 0.5 && e <= 2e4
                                            ? O(e)
                                            : q("R$ ".concat(I.toFixed(2)));
                                        },
                                        className:
                                          "px-2 py-1 text-sm rounded bg-gray-800 text-white mx-2 outline-none",
                                        placeholder: "R$ 1.00",
                                      }),
                                      (0, n.jsx)("button", {
                                        onClick: () =>
                                          O((e) => Math.min(1e4, e + 0.5)),
                                        className:
                                          "w-16 h-7 text-sm rounded bg-gray-800 hover:bg-black text-white mr-2",
                                        children: "+ 0,50",
                                      }),
                                    ],
                                  }),
                                  I < 0.5 &&
                                    (0, n.jsx)("p", {
                                      className: "text-xs text-red-500",
                                      children: "Valor m\xednimo R$ 0,50",
                                    }),
                                  I > 2e4 &&
                                    (0, n.jsx)("p", {
                                      className: "text-xs text-red-500",
                                      children: "Valor m\xe1ximo R$ 20.000,00",
                                    }),
                                ],
                              }),
                              (0, n.jsx)("div", {
                                className: "mb-2 mt-2 select-none",
                                children:
                                  I > 2e4
                                    ? (0, n.jsx)("p", {
                                        className: "text-sm text-red-500",
                                        children:
                                          "Premia\xe7\xe3o: Limite de R$ 20.000,00 excedido",
                                      })
                                    : (0, n.jsxs)("p", {
                                        className: "text-sm text-white",
                                        children: [
                                          "Premia\xe7\xe3o:",
                                          " ",
                                          (0, n.jsxs)("b", {
                                            className: "text-green-400",
                                            children: [
                                              "R$ ",
                                              isNaN(Z) ? "0,00" : Z.toFixed(2),
                                            ],
                                          }),
                                        ],
                                      }),
                              }),
                              (0, n.jsx)("div", {
                                className: "icon select-none",
                                onClick: () => _(!0),
                                children: "\uD83D\uDED2",
                              }),
                              (0, n.jsxs)("div", {
                                className: "mb-2 mt-2 select-none",
                                children: [
                                  ey &&
                                    (0, n.jsx)("p", {
                                      className: "text-red-500 mb-2",
                                      children: ey,
                                    }),
                                  (0, n.jsx)("button", {
                                    onClick: () => {
                                      if ($.length >= 10) {
                                        ex(
                                          "Seu carrinho est\xe1 lotado! Retire algum jogo e tente novamente."
                                        );
                                        return;
                                      }
                                      ex(null), _(!0);
                                      let e = [],
                                        a = Array.from(
                                          new Set(b.map(Number))
                                        ).sort((e, a) => e - a);
                                      if (
                                        ("Terno de Dezena" === u &&
                                          e.push({
                                            id: Math.random(),
                                            modality: u,
                                            prizes: p,
                                            betValue: I,
                                            premiacao: Z,
                                            dezenas: [[String(V)]],
                                          }),
                                        "Duque de Dezena" === u &&
                                          e.push({
                                            id: Math.random(),
                                            modality: u,
                                            prizes: p,
                                            betValue: I,
                                            premiacao: Z,
                                            dezenas: [[String(F)]],
                                          }),
                                        "Quina de Grupo" === u)
                                      ) {
                                        let a = [];
                                        for (let e = 0; e < b.length; e += 5)
                                          a.push([
                                            Number(b[e]),
                                            Number(b[e + 1]) || null,
                                            Number(b[e + 2]) || null,
                                            Number(b[e + 3]) || null,
                                            Number(b[e + 4]) || null,
                                          ]);
                                        e.push({
                                          id: Math.random(),
                                          modality: u,
                                          prizes: p,
                                          betValue: I,
                                          premiacao: Z,
                                          animals: a,
                                        });
                                      }
                                      if ("Quadra de Grupo" === u) {
                                        let a = [];
                                        for (let e = 0; e < b.length; e += 4)
                                          a.push([
                                            Number(b[e]),
                                            Number(b[e + 1]) || null,
                                            Number(b[e + 2]) || null,
                                            Number(b[e + 3]) || null,
                                          ]);
                                        e.push({
                                          id: Math.random(),
                                          modality: u,
                                          prizes: p,
                                          betValue: I,
                                          premiacao: Z,
                                          animals: a,
                                        });
                                      }
                                      if ("Terno de Grupo" === u) {
                                        let a = [];
                                        for (let e = 0; e < b.length; e += 3)
                                          a.push([
                                            Number(b[e]),
                                            Number(b[e + 1]) || null,
                                            Number(b[e + 2]) || null,
                                          ]);
                                        e.push({
                                          id: Math.random(),
                                          modality: u,
                                          prizes: p,
                                          betValue: I,
                                          premiacao: Z,
                                          animals: a,
                                        });
                                      }
                                      if (
                                        "Passe Vai-Vem" === u ||
                                        "Dupla de Grupo" === u
                                      ) {
                                        let a = [];
                                        for (let e = 0; e < b.length; e += 2)
                                          a.push([
                                            Number(b[e]),
                                            Number(b[e + 1]) || null,
                                          ]);
                                        e.push({
                                          id: Math.random(),
                                          modality: u,
                                          prizes: p,
                                          betValue: I,
                                          premiacao: Z,
                                          animals: a,
                                        });
                                      }
                                      "Grupo" === u &&
                                        e.push(
                                          ...a.map((e) => ({
                                            id: Math.random(),
                                            modality: u,
                                            prizes: p,
                                            betValue: I,
                                            premiacao: Z,
                                            animals: [e],
                                          }))
                                        ),
                                        "Milhar" === u &&
                                          e.push({
                                            id: Math.random(),
                                            modality: u,
                                            prizes: p,
                                            betValue: I,
                                            premiacao: Z,
                                            milhares: [R],
                                          }),
                                        "Centena" === u &&
                                          e.push({
                                            id: Math.random(),
                                            modality: u,
                                            prizes: p,
                                            betValue: I,
                                            premiacao: Z,
                                            centenas: [String(G)],
                                          }),
                                        "Dezena" === u &&
                                          e.push({
                                            id: Math.random(),
                                            modality: u,
                                            prizes: p,
                                            betValue: I,
                                            premiacao: Z,
                                            dezenas: [String(w)],
                                          }),
                                        "Unidade" === u &&
                                          e.push({
                                            id: Math.random(),
                                            modality: u,
                                            prizes: p,
                                            betValue: I,
                                            premiacao: Z,
                                            unidades: [String(k)],
                                          });
                                      let i = [...$];
                                      e.forEach((e) => {
                                        let a = i.some((a) => {
                                          switch (u) {
                                            case "Grupo":
                                              return (
                                                a.animals &&
                                                a.animals.length > 0 &&
                                                a.animals[0] === e.animals[0]
                                              );
                                            case "Milhar":
                                              return (
                                                a.milhares &&
                                                a.milhares.length > 0 &&
                                                a.milhares[0] === e.milhares[0]
                                              );
                                            case "Centena":
                                              return (
                                                a.centenas &&
                                                a.centenas.length > 0 &&
                                                a.centenas[0] === e.centenas[0]
                                              );
                                            case "Dezena":
                                              return (
                                                a.dezenas &&
                                                a.dezenas.length > 0 &&
                                                a.dezenas[0] === e.dezenas[0]
                                              );
                                            case "Unidade":
                                              return (
                                                a.unidades &&
                                                a.unidades.length > 0 &&
                                                a.unidades[0] === e.unidades[0]
                                              );
                                            default:
                                              return !1;
                                          }
                                        });
                                        a || i.push(e);
                                      }),
                                        Q(i);
                                    },
                                    className:
                                      "h-12 px-2 py-1 text-sm rounded text-white ".concat(
                                        eg()
                                          ? "bg-black opacity-50 cursor-not-allowed"
                                          : "bg-black"
                                      ),
                                    disabled: eg(),
                                    children: "Adicionar a lista de jogos",
                                  }),
                                ],
                              }),
                              (0, n.jsx)("div", {
                                className:
                                  "fixed inset-0 bg-black bg-opacity-50 ".concat(
                                    Y ? "block" : "hidden"
                                  ),
                              }),
                              (0, n.jsxs)("div", {
                                ref: X,
                                className:
                                  "z-50 select-none fixed inset-y-0 right-0 w-80 p-6 bg-gray-800 text-white transform transition-transform duration-300 border border-gray-200/10 ".concat(
                                    Y ? "translate-x-0" : "translate-x-full"
                                  ),
                                children: [
                                  (0, n.jsx)("button", {
                                    onClick: () => _(!1),
                                    children: "X",
                                  }),
                                  (0, n.jsxs)("div", {
                                    className:
                                      "game-list-container bg-gray-800 p-4 rounded overflow-y-auto max-h-[calc(100vh-500px)]",
                                    children: [
                                      (0, n.jsx)("h3", {
                                        className:
                                          "text-white text-center font-bold",
                                        children: "Lista de jogos",
                                      }),
                                      0 === $.length
                                        ? (0, n.jsx)("p", {
                                            className:
                                              "text-white text-xs text-center",
                                            children:
                                              "Sua lista de jogos est\xe1 vazia, fa\xe7a um jogo para realizar uma aposta.",
                                          })
                                        : $.map((e, a) =>
                                            (0, n.jsx)(
                                              "div",
                                              {
                                                className:
                                                  "game-item bg-gray-700 p-2 my-2 rounded",
                                                children: (0, n.jsxs)("div", {
                                                  className:
                                                    "bet mb-3 flex justify-between items-center",
                                                  children: [
                                                    (0, n.jsx)("div", {
                                                      className:
                                                        "number px-3 text-2xl",
                                                      children: (0, n.jsx)(
                                                        "p",
                                                        { children: a + 1 }
                                                      ),
                                                    }),
                                                    (0, n.jsxs)("div", {
                                                      className:
                                                        "bet-game text-left py-2 text-sm",
                                                      children: [
                                                        "Grupo" ===
                                                          e.modality &&
                                                          (0, n.jsxs)("p", {
                                                            className:
                                                              "text-capitalize",
                                                            children: [
                                                              "Grupo: ",
                                                              e.animals.join(
                                                                ", "
                                                              ),
                                                            ],
                                                          }),
                                                        "Milhar" ===
                                                          e.modality &&
                                                          (0, n.jsxs)("p", {
                                                            className:
                                                              "text-capitalize",
                                                            children: [
                                                              "Milhar: ",
                                                              e.milhares.join(
                                                                ", "
                                                              ),
                                                            ],
                                                          }),
                                                        "Centena" ===
                                                          e.modality &&
                                                          (0, n.jsxs)("p", {
                                                            className:
                                                              "text-capitalize",
                                                            children: [
                                                              "Centena: ",
                                                              e.centenas.join(
                                                                ", "
                                                              ),
                                                            ],
                                                          }),
                                                        "Dezena" ===
                                                          e.modality &&
                                                          (0, n.jsxs)("p", {
                                                            className:
                                                              "text-capitalize",
                                                            children: [
                                                              "Dezena: ",
                                                              e.dezenas.join(
                                                                ", "
                                                              ),
                                                            ],
                                                          }),
                                                        "Unidade" ===
                                                          e.modality &&
                                                          (0, n.jsxs)("p", {
                                                            className:
                                                              "text-capitalize",
                                                            children: [
                                                              "Unidade: ",
                                                              e.unidades.join(
                                                                ", "
                                                              ),
                                                            ],
                                                          }),
                                                        "Passe Vai-Vem" ===
                                                          e.modality &&
                                                          (0, n.jsxs)("p", {
                                                            className:
                                                              "text-capitalize",
                                                            children: [
                                                              "Passe Vai-Vem:",
                                                              " ",
                                                              e.animals
                                                                .map((e) =>
                                                                  e.join("-")
                                                                )
                                                                .join(", "),
                                                            ],
                                                          }),
                                                        "Dupla de Grupo" ===
                                                          e.modality &&
                                                          (0, n.jsxs)("p", {
                                                            className:
                                                              "text-capitalize",
                                                            children: [
                                                              "Dupla de Grupo:",
                                                              " ",
                                                              e.animals
                                                                .map((e) =>
                                                                  e.join("-")
                                                                )
                                                                .join(", "),
                                                            ],
                                                          }),
                                                        "Terno de Grupo" ===
                                                          e.modality &&
                                                          (0, n.jsxs)("p", {
                                                            className:
                                                              "text-capitalize",
                                                            children: [
                                                              "Terno de Grupo:",
                                                              " ",
                                                              e.animals
                                                                .map((e) =>
                                                                  e.join("-")
                                                                )
                                                                .join(", "),
                                                            ],
                                                          }),
                                                        "Quadra de Grupo" ===
                                                          e.modality &&
                                                          (0, n.jsxs)("p", {
                                                            className:
                                                              "text-capitalize",
                                                            children: [
                                                              "Quadra de Grupo:",
                                                              " ",
                                                              e.animals
                                                                .map((e) =>
                                                                  e.join("-")
                                                                )
                                                                .join(", "),
                                                            ],
                                                          }),
                                                        "Quina de Grupo" ===
                                                          e.modality &&
                                                          (0, n.jsxs)("p", {
                                                            className:
                                                              "text-capitalize",
                                                            children: [
                                                              "Quina de Grupo:",
                                                              " ",
                                                              e.animals
                                                                .map((e) =>
                                                                  e.join("-")
                                                                )
                                                                .join(", "),
                                                            ],
                                                          }),
                                                        "Duque de Dezena" ===
                                                          e.modality &&
                                                          (0, n.jsxs)("p", {
                                                            className:
                                                              "text-capitalize",
                                                            children: [
                                                              "Duque de Dezena:",
                                                              e.dezenas
                                                                .map((e) => {
                                                                  let a =
                                                                    String(
                                                                      e[0]
                                                                    );
                                                                  return " "
                                                                    .concat(
                                                                      a.substring(
                                                                        0,
                                                                        2
                                                                      ),
                                                                      "-"
                                                                    )
                                                                    .concat(
                                                                      a.substring(
                                                                        2,
                                                                        4
                                                                      )
                                                                    );
                                                                })
                                                                .join(", "),
                                                            ],
                                                          }),
                                                        "Terno de Dezena" ===
                                                          e.modality &&
                                                          (0, n.jsxs)("p", {
                                                            className:
                                                              "text-capitalize",
                                                            children: [
                                                              "Terno de Dezena:",
                                                              e.dezenas
                                                                .map((e) => {
                                                                  let a =
                                                                    String(
                                                                      e[0]
                                                                    );
                                                                  return " "
                                                                    .concat(
                                                                      a.substring(
                                                                        0,
                                                                        2
                                                                      ),
                                                                      "-"
                                                                    )
                                                                    .concat(
                                                                      a.substring(
                                                                        2,
                                                                        4
                                                                      ),
                                                                      "-"
                                                                    )
                                                                    .concat(
                                                                      a.substring(
                                                                        4,
                                                                        6
                                                                      )
                                                                    );
                                                                })
                                                                .join(", "),
                                                            ],
                                                          }),
                                                        (0, n.jsxs)("p", {
                                                          children: [
                                                            (0, n.jsx)("span", {
                                                              children:
                                                                "Pr\xeamio:",
                                                            }),
                                                            " ",
                                                            e.prizes.join(", "),
                                                          ],
                                                        }),
                                                        (0, n.jsxs)("p", {
                                                          children: [
                                                            (0, n.jsx)("span", {
                                                              children:
                                                                "Valor:",
                                                            }),
                                                            " R$ ",
                                                            e.betValue.toFixed(
                                                              2
                                                            ),
                                                          ],
                                                        }),
                                                      ],
                                                    }),
                                                    (0, n.jsx)("div", {
                                                      className:
                                                        "remove-bet px-3 cursor-pointer",
                                                      onClick: () => eA(a),
                                                      children: (0, n.jsx)(
                                                        "p",
                                                        {
                                                          className: "m-0",
                                                          children: "X",
                                                        }
                                                      ),
                                                    }),
                                                  ],
                                                }),
                                              },
                                              a
                                            )
                                          ),
                                    ],
                                  }),
                                  (0, n.jsxs)("div", {
                                    className:
                                      "flex items-center mb-5 text-sm mt-5",
                                    children: [
                                      (0, n.jsx)("div", {
                                        className:
                                          "relative w-11 h-7 transition-all rounded-full border-2 ".concat(
                                            ei
                                              ? "border-green-500"
                                              : "border-white"
                                          ),
                                        onClick: () => en(!ei),
                                        children: (0, n.jsx)("div", {
                                          className:
                                            "absolute top-1 left-1 w-4 h-4 bg-white rounded-full shadow-md transition-transform ".concat(
                                              ei
                                                ? "transform translate-x-4"
                                                : ""
                                            ),
                                        }),
                                      }),
                                      (0, n.jsx)("label", {
                                        htmlFor: "instantanea",
                                        className: "ml-3 text-white",
                                        children: "Instant\xe2nea",
                                      }),
                                    ],
                                  }),
                                  ei
                                    ? (0, n.jsx)("h3", {
                                        className: "text-white text-sm mb-5",
                                        children:
                                          "Resultado instant\xe2neo selecionado.",
                                      })
                                    : (0, n.jsxs)(n.Fragment, {
                                        children: [
                                          (0, n.jsx)("h3", {
                                            className:
                                              "text-white text-sm mb-5",
                                            children: "Selecione um estado",
                                          }),
                                          (0, n.jsxs)("select", {
                                            value: eo,
                                            onChange: (e) => {
                                              let a = e.target.value;
                                              ed(a), eC(a);
                                            },
                                            className:
                                              "mb-5 custom-select bg-gray-800 text-white rounded border border-white w-full p-2 outline-none",
                                            children: [
                                              (0, n.jsx)("option", {
                                                disabled: !0,
                                                value: "",
                                                className: "bg-gray-700",
                                                children: "Selecione um estado",
                                              }),
                                              (0, n.jsx)("option", {
                                                value: "RJ",
                                                className: "bg-gray-700",
                                                children: "Rio de Janeiro",
                                              }),
                                              (0, n.jsx)("option", {
                                                value: "SP",
                                                className: "bg-gray-700",
                                                children: "S\xe3o Paulo",
                                              }),
                                              (0, n.jsx)("option", {
                                                value: "GO",
                                                className: "bg-gray-700",
                                                children: "Goi\xe1s",
                                              }),
                                              (0, n.jsx)("option", {
                                                value: "MG",
                                                className: "bg-gray-700",
                                                children: "Minas Gerais",
                                              }),
                                              (0, n.jsx)("option", {
                                                value: "BA",
                                                className: "bg-gray-700",
                                                children: "Bahia",
                                              }),
                                              (0, n.jsx)("option", {
                                                value: "PB",
                                                className: "bg-gray-700",
                                                children: "Para\xedba",
                                              }),
                                              (0, n.jsx)("option", {
                                                value: "DF",
                                                className: "bg-gray-700",
                                                children: "Bras\xedlia",
                                              }),
                                              (0, n.jsx)("option", {
                                                value: "CE",
                                                className: "bg-gray-700",
                                                children: "Cear\xe1",
                                              }),
                                            ],
                                          }),
                                          (0, n.jsxs)("select", {
                                            value:
                                              null == eh ? void 0 : eh.time,
                                            onChange: (e) =>
                                              eu(
                                                ec[e.target.selectedIndex - 1]
                                              ),
                                            className:
                                              "mb-5 custom-select bg-gray-800 text-white rounded border border-white w-full p-2 outline-none",
                                            children: [
                                              (0, n.jsx)("option", {
                                                disabled: !0,
                                                selected: !0,
                                                value: "",
                                                className: "bg-gray-700",
                                                children: "Escolha o sorteio",
                                              }),
                                              ec.map((e, a) =>
                                                (0, n.jsxs)(
                                                  "option",
                                                  {
                                                    value: e.time,
                                                    className: "bg-gray-700",
                                                    children: [
                                                      e.timeFormatted,
                                                      " - ",
                                                      e.lottery,
                                                    ],
                                                  },
                                                  a
                                                )
                                              ),
                                            ],
                                          }),
                                        ],
                                      }),
                                  (0, n.jsxs)("h3", {
                                    className:
                                      "text-white text-center text-sm mb-3",
                                    children: ["Total: R$ ", ee.toFixed(2)],
                                  }),
                                  a
                                    ? (0, n.jsx)("button", {
                                        className:
                                          "w-full px-4 py-1 text-sm rounded-md text-white ".concat(
                                            0 !== $.length && (ei || "" !== eo)
                                              ? "bg-black "
                                              : "bg-black opacity-50 cursor-not-allowed"
                                          ),
                                        disabled:
                                          0 === $.length || (!ei && "" === eo),
                                        onClick: ej,
                                        children: "Apostar jogos",
                                      })
                                    : (0, n.jsx)("button", {
                                        onClick: () =>
                                          e.push({
                                            pathname: e.pathname,
                                            query: {
                                              modal: "auth",
                                              tab: "entrar",
                                            },
                                          }),
                                        className:
                                          "bg-green-600 text-black w-full px-4 py-1 rounded-md  text-sm hover:bg-green-700 transition duration-300 ease-in-out mb-2",
                                        children: "Depositar",
                                      }),
                                ],
                              }),
                            ],
                          }),
                        "resultados" === c && (0, n.jsx)(C, {}),
                        "historico" === c &&
                          (0, n.jsx)(A, {
                            setIsModalOpen: es,
                            setApiResult: er,
                          }),
                        "cotacao" === c && (0, n.jsx)(N, {}),
                      ],
                    }),
                  ],
                }),
                (0, n.jsx)(x, {
                  isOpen: et,
                  onClose: () => es(!1),
                  apiData: el,
                  activeTabMain: c,
                  setActiveTabMain: h,
                }),
              ],
            })
          );
        },
        R = () => (0, n.jsx)(r.Z, { children: (0, n.jsx)(E, {}) });
    },
  },
  function (e) {
    e.O(0, [664, 503, 684, 774, 888, 179], function () {
      return e((e.s = 9499));
    }),
      (_N_E = e.O());
  },
]);
